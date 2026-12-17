<?php

declare(strict_types=1);

namespace Drupal\drupal11_examples_formatter;

use Drupal\Component\Utility\Html;

/**
 * Estimates whole reading minutes from text or HTML.
 */
final class ReadingTime {

  /**
   * Constructs the estimator with a positive reading speed.
   */
  public function __construct(protected int $wordsPerMinute) {
    if ($wordsPerMinute < 1) {
      throw new \InvalidArgumentException('Reading speed must be positive.');
    }
  }

  /**
   * Counts runs of letters or digits and rounds up, with a minimum of one.
   */
  public function calculate(string $text): int {
    // Separate adjacent HTML elements so their words do not run together.
    $plain_text = Html::decodeEntities(strip_tags(str_replace('<', ' <', $text)));
    $words = preg_match_all('/[\p{L}\p{N}]+/u', $plain_text);
    return max(1, (int) ceil($words / $this->wordsPerMinute));
  }

}
