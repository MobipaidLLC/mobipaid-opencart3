<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit;

use Mobipaid\OpenCart\Test\TestCase;

final class PosLinkTest extends TestCase
{
 protected function setUp(): void
 {
  parent::setUp();
  require_once MOBIPAID_SRC . '/catalog/controller/mobipaid/mobipaidposlink.php';
 }

 public function test_normalize_currencies_accepts_arrays_and_comma_lists(): void
 {
  $this->assertSame(
   ['ZAR', 'EUR', 'NAD', 'USD'],
   \MobipaidPosLink::normalizeCurrencies(['ZAR,EUR', ' nad ', 'ZAR', 'USD', 'RAND', '', 12, null])
  );
  $this->assertSame(['ZAR'], \MobipaidPosLink::normalizeCurrencies('zar'));
  $this->assertSame([], \MobipaidPosLink::normalizeCurrencies(null));
 }

 public function test_missing_currencies_compares_normalised_codes(): void
 {
  $posLink = ['currency' => ['ZAR,EUR', 'NAD']];

  $this->assertSame([], \MobipaidPosLink::missingCurrencies($posLink, ['eur', 'ZAR']));
  $this->assertSame(['USD'], \MobipaidPosLink::missingCurrencies($posLink, ['ZAR', 'USD']));
  $this->assertSame(['ZAR'], \MobipaidPosLink::missingCurrencies([], ['ZAR']));
 }

 public function test_has_custom_fields_ignores_empty_values(): void
 {
  $this->assertFalse(\MobipaidPosLink::hasCustomFields(['additional_info' => null, 'additional_info_text' => [], 'additional_info_dropdown' => '']));
  $this->assertTrue(\MobipaidPosLink::hasCustomFields(['additional_info_dropdown' => ['size' => 'S, M']]));
 }

 public function test_update_body_keeps_known_settings_only(): void
 {
  $posLink = [
   'result' => 'success',
   'currency' => ['ZAR'],
   'redirect_url' => 'https://mobipaid.com',
   'tax_id' => '',
   'moto_enabled' => false,
   'ref_number_prefix' => null,
   'additional_info' => ['Product' => 'Shirt'],
   'pa_payment_url' => 'https://pay.example/x',
  ];

  $this->assertSame(
   ['redirect_url' => 'https://mobipaid.com', 'tax_id' => '', 'moto_enabled' => false, 'currency' => ['ZAR', 'EUR']],
   \MobipaidPosLink::updateBody($posLink, ['EUR'])
  );
 }
}
