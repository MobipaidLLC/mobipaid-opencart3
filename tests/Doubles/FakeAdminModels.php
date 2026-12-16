<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Doubles;

/** setting/setting, localisation/order_status, localisation/geo_zone and localisation/currency models. */
final class FakeAdminModels
{
 public array $saved = [];

 /** Store currencies as OpenCart returns them, keyed by code. */
 public array $currencies = [
  'ZAR' => ['code' => 'ZAR', 'status' => '1'],
  'USD' => ['code' => 'USD', 'status' => '0'],
 ];

 public function editSetting(string $code, array $settings): void
 {
  $this->saved[$code] = $settings;
 }

 public function getOrderStatuses(): array
 {
  return [
   ['order_status_id' => '1', 'name' => 'Pending'],
   ['order_status_id' => '2', 'name' => 'Processing'],
   ['order_status_id' => '10', 'name' => 'Failed'],
   ['order_status_id' => '11', 'name' => 'Refunded'],
  ];
 }

 public function getCurrencies(): array
 {
  return $this->currencies;
 }

 public function getGeoZones(): array
 {
  return [['geo_zone_id' => '3', 'name' => 'UK VAT Zone']];
 }
}
