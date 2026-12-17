<?php

declare(strict_types=1);

namespace Drupal\drupal11_examples_hooks\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\StringTranslation\TranslationInterface;
use Drupal\drupal11_examples_hooks\TitleCleaner;
use Drupal\node\NodeForm;
use Drupal\node\NodeInterface;

/**
 * Implements hooks in an automatically registered, autowired service.
 */
final class ExampleHooks {

  use StringTranslationTrait;

  /**
   * Constructs the hook service.
   */
  public function __construct(
    protected TitleCleaner $titleCleaner,
    TranslationInterface $string_translation,
  ) {
    $this->setStringTranslation($string_translation);
  }

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?array {
    if ($route_name === 'help.page.drupal11_examples_hooks') {
      return [
        '#markup' => $this->t('This example cleans node titles on save and describes that behaviour on node forms.'),
      ];
    }
    return NULL;
  }

  /**
   * Implements hook_ENTITY_TYPE_presave() for nodes.
   */
  #[Hook('node_presave')]
  public function nodePresave(NodeInterface $node): void {
    $node->setTitle($this->titleCleaner->clean($node->getTitle()));
  }

  /**
   * Implements hook_form_alter().
   */
  #[Hook('form_alter')]
  public function formAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    // NodeForm covers both add and edit forms, regardless of the bundle's ID.
    if ($form_state->getFormObject() instanceof NodeForm && isset($form['title']['widget'][0]['value'])) {
      $form['title']['widget'][0]['value']['#description'] = $this->t('Extra whitespace in the title is removed when you save.');
    }
  }

}
