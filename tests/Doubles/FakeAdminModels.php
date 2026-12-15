<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Doubles;

/** setting/setting, localisation/order_status and localisation/geo_zone models. */
final class FakeAdminModels
{
 public array $saved = [];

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

 public function getGeoZones(): array
 {
  return [['geo_zone_id' => '3', 'name' => 'UK VAT Zone']];
 }
}
