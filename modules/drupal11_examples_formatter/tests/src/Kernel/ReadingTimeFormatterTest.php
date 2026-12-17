<?php

declare(strict_types=1);

namespace Drupal\Tests\drupal11_examples_formatter\Kernel;

use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the formatter's discovery, service injection and rendered output.
 */
#[Group('drupal11_examples_formatter')]
#[RunTestsInSeparateProcesses]
final class ReadingTimeFormatterTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'filter',
    'text',
    'node',
    'drupal11_examples',
    'drupal11_examples_formatter',
  ];

  /**
   * Tests a node body rendered with the configured formatter.
   */
  public function testBodyReadingTime(): void {
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installSchema('node', ['node_access']);
    $this->installConfig(['system', 'user', 'node', 'filter']);
    NodeType::create(['type' => 'page', 'name' => 'Page'])->save();
    FieldStorageConfig::create([
      'field_name' => 'body',
      'entity_type' => 'node',
      'type' => 'text_with_summary',
    ])->save();
    FieldConfig::create([
      'field_name' => 'body',
      'entity_type' => 'node',
      'bundle' => 'page',
      'label' => 'Body',
    ])->save();

    $display = EntityViewDisplay::create([
      'targetEntityType' => 'node',
      'bundle' => 'page',
      'mode' => 'default',
      'status' => TRUE,
    ]);
    $display->setComponent('body', [
      'type' => 'drupal11_examples_reading_time',
      'label' => 'hidden',
    ])->save();

    $node = Node::create([
      'type' => 'page',
      'title' => 'Reading example',
      'body' => [
        'value' => '<p>' . str_repeat('word ', 201) . '</p>',
        'summary' => 'A short summary.',
        'format' => 'plain_text',
      ],
    ]);
    $node->save();

    // Going through the display exercises the plugin factory and container.
    $formatter = $display->getRenderer('body');
    $build = $formatter->view($node->get('body'), 'en');
    $output = (string) $this->container->get('renderer')->renderInIsolation($build);
    $this->assertStringContainsString('2 minutes read', $output);
    $this->assertStringNotContainsString('word', $output);

    $node->set('body', ['value' => 'Short text', 'format' => 'plain_text']);
    $build = $formatter->view($node->get('body'), 'en');
    $output = (string) $this->container->get('renderer')->renderInIsolation($build);
    $this->assertStringContainsString('1 minute read', $output);
  }

}
