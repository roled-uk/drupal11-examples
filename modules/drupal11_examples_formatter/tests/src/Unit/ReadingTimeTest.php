<?php

declare(strict_types=1);

namespace Drupal\Tests\drupal11_examples_formatter\Unit;

use Drupal\drupal11_examples_formatter\ReadingTime;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests reading-time estimates independently of the formatter.
 */
#[Group('drupal11_examples_formatter')]
final class ReadingTimeTest extends UnitTestCase {

  /**
   * Tests text handling and rounding at a known reading speed.
   */
  #[DataProvider('textProvider')]
  public function testCalculate(string $text, int $expected): void {
    $this->assertSame($expected, (new ReadingTime(2))->calculate($text));
  }

  /**
   * Provides inputs with two words per minute to make boundaries explicit.
   */
  public static function textProvider(): array {
    return [
      'empty' => ['', 1],
      'whitespace' => [" \t\n ", 1],
      'punctuation only' => ['... !', 1],
      'HTML only' => ['<p><br></p>', 1],
      'one word' => ['Example', 1],
      'exact minute' => ['One two', 1],
      'round upwards' => ['One two three', 2],
      'exact two minutes' => ['One two three four', 2],
      'HTML and attributes' => ['<p class="ignore these words">One <em>two</em> three.</p>', 2],
      'adjacent paragraphs' => ['<p>One</p><p>two</p><p>three</p>', 2],
      'entities' => ['One&nbsp;two&#32;three', 2],
      'Unicode' => ['Café déjà vu', 2],
    ];
  }

  /**
   * Tests that the constructor's reading speed controls the estimate.
   */
  public function testReadingSpeed(): void {
    $this->assertSame(3, (new ReadingTime(1))->calculate('One two three'));
  }

  /**
   * Tests invalid service parameter values.
   */
  #[DataProvider('invalidSpeedProvider')]
  public function testInvalidSpeed(int $speed): void {
    $this->expectException(\InvalidArgumentException::class);
    new ReadingTime($speed);
  }

  /**
   * Provides speeds which would make the estimate meaningless.
   */
  public static function invalidSpeedProvider(): array {
    return [[0], [-1]];
  }

}
