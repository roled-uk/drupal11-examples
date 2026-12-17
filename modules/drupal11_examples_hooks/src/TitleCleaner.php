<?php

declare(strict_types=1);

namespace Drupal\drupal11_examples_hooks;

/**
 * Normalises whitespace independently of entity storage and hooks.
 */
final class TitleCleaner {

  /**
   * Trims a title and replaces runs of whitespace with one space.
   */
  public function clean(string $title): string {
    return trim(preg_replace('/\s+/u', ' ', $title));
  }

}
