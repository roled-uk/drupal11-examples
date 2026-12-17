<?php

declare(strict_types=1);

namespace Drupal\drupal11_examples_settings\Controller;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Displays configuration with the cache metadata needed for invalidation.
 */
final class MessageController extends ControllerBase {

  /**
   * Constructs the controller with the configuration factory.
   */
  public function __construct(protected ConfigFactoryInterface $exampleConfigFactory) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static($container->get('config.factory'));
  }

  /**
   * Returns the configured message as safely escaped text.
   */
  public function message(): array {
    $config = $this->exampleConfigFactory->get('drupal11_examples_settings.settings');
    $build = ['#plain_text' => $config->get('message')];
    // Configuration changes invalidate cached pages containing this message.
    CacheableMetadata::createFromObject($config)->applyTo($build);
    return $build;
  }

}
