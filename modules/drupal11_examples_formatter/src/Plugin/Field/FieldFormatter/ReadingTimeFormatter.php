<?php

declare(strict_types=1);

namespace Drupal\drupal11_examples_formatter\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\drupal11_examples_formatter\ReadingTime;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Displays a reading-time estimate for each field item.
 */
#[FieldFormatter(
  id: 'drupal11_examples_reading_time',
  label: new TranslatableMarkup('Reading time'),
  field_types: ['text', 'text_long', 'text_with_summary', 'string_long'],
)]
final class ReadingTimeFormatter extends FormatterBase implements ContainerFactoryPluginInterface {

  /**
   * Constructs the formatter with its estimator.
   *
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\Core\Field\FieldDefinitionInterface $field_definition
   *   The field definition.
   * @param array $settings
   *   The formatter settings.
   * @param string $label
   *   The label display setting.
   * @param string $view_mode
   *   The view mode.
   * @param array $third_party_settings
   *   The third-party settings.
   * @param \Drupal\drupal11_examples_formatter\ReadingTime $readingTime
   *   The reading-time estimator.
   */
  public function __construct(
    $plugin_id,
    $plugin_definition,
    FieldDefinitionInterface $field_definition,
    array $settings,
    $label,
    $view_mode,
    array $third_party_settings,
    protected ReadingTime $readingTime,
  ) {
    parent::__construct($plugin_id, $plugin_definition, $field_definition, $settings, $label, $view_mode, $third_party_settings);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $plugin_id,
      $plugin_definition,
      $configuration['field_definition'],
      $configuration['settings'],
      $configuration['label'],
      $configuration['view_mode'],
      $configuration['third_party_settings'],
      $container->get('drupal11_examples_formatter.reading_time'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = [];
    foreach ($items as $delta => $item) {
      $minutes = $this->readingTime->calculate($item->value);
      $elements[$delta] = [
        '#markup' => $this->formatPlural($minutes, '1 minute read', '@count minutes read'),
      ];
    }
    return $elements;
  }

  /**
   * {@inheritdoc}
   */
  public function settingsSummary() {
    // Reading speed belongs to the service, rather than individual formatters.
    return [$this->t('Estimated from the full field value.')];
  }

}
