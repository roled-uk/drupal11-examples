<?php

declare(strict_types=1);

namespace Drupal\Tests\drupal11_examples_hooks\Unit;

use Drupal\drupal11_examples_hooks\TitleCleaner;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests the title cleaning rule without bootstrapping Drupal.
 */
#[Group('drupal11_examples_hooks')]
final class TitleCleanerTest extends UnitTestCase {

  /**
   * Tests that whitespace is normalised without changing other characters.
   */
  #[DataProvider('titleProvider')]
  public function testClean(string $title, string $expected): void {
    $this->assertSame($expected, (new TitleCleaner())->clean($title));
  }

  /**
   * Provides titles and their cleaned values.
   */
  public static function titleProvider(): array {
    return [
      'empty' => ['', ''],
      'whitespace only' => [" \t\n ", ''],
      'already clean' => ['A useful title', 'A useful title'],
      'spaces and line breaks' => ["  A\t useful\n\r title  ", 'A useful title'],
      'non-breaking spaces' => ["\u{00A0}A\u{00A0}\u{00A0}title\u{00A0}", 'A title'],
      'punctuation' => ['  A title: part-2!  ', 'A title: part-2!'],
    ];
  }

}
