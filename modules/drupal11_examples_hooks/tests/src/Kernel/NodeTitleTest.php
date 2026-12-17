<?php

declare(strict_types=1);

namespace Drupal\Tests\drupal11_examples_hooks\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that the discovered presave hook cleans stored node titles.
 */
#[Group('drupal11_examples_hooks')]
#[RunTestsInSeparateProcesses]
final class NodeTitleTest extends KernelTestBase {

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
    'drupal11_examples_hooks',
  ];

  /**
   * Tests cleaning on both insertion and update through entity storage.
   */
  public function testStoredTitle(): void {
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installSchema('node', ['node_access']);
    $this->installConfig(['system', 'user', 'node']);
    NodeType::create(['type' => 'page', 'name' => 'Page'])->save();

    $node = Node::create([
      'type' => 'page',
      'title' => "  A\t useful\n title  ",
    ]);
    $node->save();

    $storage = $this->container->get('entity_type.manager')->getStorage('node');
    $storage->resetCache([$node->id()]);
    /** @var \Drupal\node\NodeInterface $stored */
    $stored = $storage->load($node->id());
    $this->assertSame('A useful title', $stored->getTitle());

    $stored->setTitle("  An\n updated\t title ")->save();
    $storage->resetCache([$node->id()]);
    $this->assertSame('An updated title', $storage->load($node->id())->getTitle());
  }

}
