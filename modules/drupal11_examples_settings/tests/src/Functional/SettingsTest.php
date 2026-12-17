<?php

declare(strict_types=1);

namespace Drupal\Tests\drupal11_examples_settings\Functional;

use Drupal\Tests\BrowserTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests access, automatic configuration saving and the public message.
 */
#[Group('drupal11_examples_settings')]
#[RunTestsInSeparateProcesses]
final class SettingsTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'drupal11_examples_settings',
    'page_cache',
    'dynamic_page_cache',
  ];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * Tests the complete settings workflow with a single Drupal installation.
   */
  public function testSettingsWorkflow(): void {
    $this->drupalGet('/drupal11-examples/message');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('Welcome to the Drupal 11 examples.');
    // A second anonymous request ensures the old output is cached.
    $this->drupalGet('/drupal11-examples/message');
    $this->assertSession()->responseHeaderEquals('X-Drupal-Cache', 'HIT');

    $this->drupalGet('/admin/config/development/drupal11-examples');
    $this->assertSession()->statusCodeEquals(403);

    $admin = $this->drupalCreateUser(['administer drupal11 examples']);
    $this->drupalLogin($admin);
    $this->drupalGet('/admin/config/development/drupal11-examples');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->fieldValueEquals('message', 'Welcome to the Drupal 11 examples.');

    $message = 'A new example message with <em>literal markup</em>.';
    $this->submitForm(['message' => $message], 'Save configuration');
    $this->assertSession()->pageTextContains('The configuration options have been saved.');
    $this->assertSession()->fieldValueEquals('message', $message);
    $this->assertSame($message, $this->config('drupal11_examples_settings.settings')->get('message'));

    $this->drupalLogout();
    $this->drupalGet('/drupal11-examples/message');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains($message);
    $this->assertSession()->pageTextNotContains('Welcome to the Drupal 11 examples.');
    $this->assertSession()->elementNotExists('css', 'em');
  }

}
