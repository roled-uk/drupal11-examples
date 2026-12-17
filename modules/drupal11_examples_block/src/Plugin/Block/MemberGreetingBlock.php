<?php

declare(strict_types=1);

namespace Drupal\drupal11_examples_block\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Greets members with output that varies by the current user's ID.
 */
#[Block(
  id: 'drupal11_examples_member_greeting',
  admin_label: new TranslatableMarkup('Member greeting'),
  category: new TranslatableMarkup('Examples'),
)]
final class MemberGreetingBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * Constructs the block with the current account proxy.
   *
   * @param array $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\Core\Session\AccountProxyInterface $currentUser
   *   The current user proxy.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected AccountProxyInterface $currentUser,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static($configuration, $plugin_id, $plugin_definition, $container->get('current_user'));
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $message = $this->currentUser->isAuthenticated()
      ? $this->t('Hello, @name.', ['@name' => $this->currentUser->getDisplayName()])
      : $this->t('Log in to see your member greeting.');

    return [
      '#markup' => $message,
      '#cache' => [
        'contexts' => ['user'],
        'tags' => $this->getCacheTags(),
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheContexts() {
    // Expose variation before build(), including to the block view builder.
    return Cache::mergeContexts(parent::getCacheContexts(), ['user']);
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheTags() {
    // A renamed account must invalidate its cached greeting as well.
    $tags = $this->currentUser->isAuthenticated()
      ? ['user:' . $this->currentUser->id()]
      : [];
    return Cache::mergeTags(parent::getCacheTags(), $tags);
  }

}
