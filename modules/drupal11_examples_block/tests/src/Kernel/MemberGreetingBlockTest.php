<?php

declare(strict_types=1);

namespace Drupal\Tests\drupal11_examples_block\Kernel;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Session\AnonymousUserSession;
use Drupal\KernelTests\KernelTestBase;
use Drupal\user\Entity\User;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests greeting output and cache variation for anonymous and named users.
 */
#[Group('drupal11_examples_block')]
#[RunTestsInSeparateProcesses]
final class MemberGreetingBlockTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'block',
    'drupal11_examples',
    'drupal11_examples_block',
  ];

  /**
   * Tests that rendering uses the injected account and declares user variation.
   */
  public function testGreeting(): void {
    $this->installEntitySchema('user');
    $this->installConfig(['system', 'user']);
    $current_user = $this->container->get('current_user');
    $current_user->setAccount(new AnonymousUserSession());
    $block = $this->container->get('plugin.manager.block')->createInstance('drupal11_examples_member_greeting');
    $renderer = $this->container->get('renderer');

    $build = $block->build();
    $this->assertContains('user', $block->getCacheContexts());
    $this->assertSame(['user'], CacheableMetadata::createFromRenderArray($build)->getCacheContexts());
    $this->assertStringContainsString('Log in to see your member greeting.', (string) $renderer->renderInIsolation($build));

    $member = User::create(['name' => 'Example <member>', 'status' => 1]);
    $member->save();
    $current_user->setAccount($member);
    $build = $block->build();
    $this->assertContains('user', $block->getCacheContexts());
    $metadata = CacheableMetadata::createFromRenderArray($build);
    $this->assertSame(['user'], $metadata->getCacheContexts());
    $this->assertContains('user:' . $member->id(), $metadata->getCacheTags());
    $output = (string) $renderer->renderInIsolation($build);
    $this->assertStringContainsString('Hello, Example &lt;member&gt;.', $output);
    $this->assertStringNotContainsString('<member>', $output);
    $this->assertStringNotContainsString('Log in', $output);
  }

}
