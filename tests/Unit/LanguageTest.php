<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit;

use Mobipaid\OpenCart\Test\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/** Every translation has exactly the keys and placeholders of en-gb. */
final class LanguageTest extends TestCase
{
 public static function files(): array
 {
  $files = [];
  foreach (['admin', 'catalog'] as $app) {
   foreach (glob(MOBIPAID_SRC . '/' . $app . '/language/*/extension/payment/mobipaid.php') as $file) {
    $code = basename(dirname($file, 3));
    $files[$app . ' ' . $code] = [$app, $code];
   }
  }

  return $files;
 }

 private static function strings(string $app, string $code): array
 {
  $_ = [];
  require MOBIPAID_SRC . '/' . $app . '/language/' . $code . '/extension/payment/mobipaid.php';

  return $_;
 }

 #[DataProvider('files')]
 public function test_translation_matches_en_gb(string $app, string $code): void
 {
  $english = self::strings($app, 'en-gb');
  $strings = self::strings($app, $code);

  $this->assertSame(array_keys($english), array_keys($strings));
  foreach ($english as $key => $value) {
   $this->assertNotSame('', trim($strings[$key]), $key);
   $this->assertSame(substr_count($value, '%s'), substr_count($strings[$key], '%s'), $key);
  }
  $this->assertSame('Mobipaid', $strings[array_key_first($strings)]);
 }

 public function test_every_admin_language_has_a_catalog_language(): void
 {
  $codes = static fn(string $app) => array_map('basename', glob(MOBIPAID_SRC . '/' . $app . '/language/*', GLOB_ONLYDIR));

  $this->assertSame($codes('admin'), $codes('catalog'));
  $this->assertCount(19, $codes('admin'));
 }
}
