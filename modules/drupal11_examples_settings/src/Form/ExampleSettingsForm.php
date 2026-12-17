<?php

declare(strict_types=1);

namespace Drupal\drupal11_examples_settings\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Demonstrates automatic configuration loading and saving with #config_target.
 */
final class ExampleSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'drupal11_examples_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['drupal11_examples_settings.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['message'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Public message'),
      '#description' => $this->t('Shown as plain text on the example message page.'),
      '#required' => TRUE,
      '#config_target' => 'drupal11_examples_settings.settings:message',
    ];

    // The parent loads defaults and saves mapped values; no submit override.
    return parent::buildForm($form, $form_state);
  }

}
