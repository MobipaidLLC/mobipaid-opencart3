<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Doubles;

/** setting/setting, setting/event and the localisation order_status, geo_zone and currency models. */
final class FakeAdminModels
{
 public array $saved = [];

 /** Registered events, keyed by code. */
 public array $events = [];

 /** Store currencies as OpenCart returns them, keyed by code. */
 public array $currencies = [
  'ZAR' => ['code' => 'ZAR', 'status' => '1'],
  'USD' => ['code' => 'USD', 'status' => '0'],
 ];

 public function editSetting(string $code, array $settings): void
 {
  $this->saved[$code] = $settings;
 }

 public function addEvent(string $code, string $trigger, string $action): void
 {
  $this->events[$code] = [$trigger, $action];
 }

 public function deleteEventByCode(string $code): void
 {
  unset($this->events[$code]);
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
