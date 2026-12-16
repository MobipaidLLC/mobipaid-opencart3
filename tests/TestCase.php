<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test;

use Mobipaid\OpenCart\Test\Doubles\FakeAdminModels;
use Mobipaid\OpenCart\Test\Doubles\FakeCatalogModels;
use Mobipaid\OpenCart\Test\Doubles\FakeDb;
use Mobipaid\OpenCart\Test\Doubles\FakeOrderModel;

/** Base test case: an OpenCart registry with doubles, and a scripted Mobipaid API. */
abstract class TestCase extends \PHPUnit\Framework\TestCase
{
 protected \Registry $registry;
 protected FakeDb $db;
 protected FakeOrderModel $orders;
 protected FakeCatalogModels $catalog;
 protected FakeAdminModels $admin;

 /** @var array<int, array{url: string, method: string, headers: array, payload: string}> */
 protected array $apiCalls = [];

 protected function setUp(): void
 {
  parent::setUp();

  if (is_file($this->logFile())) {
   unlink($this->logFile());
  }

  if (class_exists('MobipaidApi', false)) {
   \MobipaidApi::$transport = null;
   \MobipaidApi::$access_key = '';
   \MobipaidApi::$is_test_mode = false;
   \MobipaidApi::$backoff_us = 0;
  }
 }

 /** Build a registry for the catalog or admin application. */
 protected function boot(string $app): \Registry
 {
  $dir = MOBIPAID_SRC . '/' . $app . '/';
  $registry = new \Registry();
  $this->db = new FakeDb();
  $this->orders = new FakeOrderModel();
  $this->catalog = new FakeCatalogModels();
  $this->admin = new FakeAdminModels();

  $registry->set('load', new \Loader($registry, $dir));
  $registry->set('language', new \Language($dir));
  $registry->set('config', new \Config());
  $registry->set('request', new \Request());
  $registry->set('response', new \Response());
  $registry->set('session', new \Session());
  $registry->set('url', new \Url());
  $registry->set('cache', new \Cache());
  $registry->set('document', new \Document());
  $registry->set('cart', new \Cart());
  $registry->set('currency', new \Currency());
  $registry->set('user', new \User());
  $registry->set('db', $this->db);
  $registry->set('model_checkout_order', $this->orders);
  $registry->set('model_account_order', $this->catalog);
  $registry->set('model_catalog_product', $this->catalog);
  $registry->set('model_setting_setting', $this->admin);
  $registry->set('model_setting_event', $this->admin);
  $registry->set('model_localisation_order_status', $this->admin);
  $registry->set('model_localisation_geo_zone', $this->admin);
  $registry->set('model_localisation_currency', $this->admin);

  return $this->registry = $registry;
 }

 /** Answer the next API requests with the given [status, body] pairs (null = network error). */
 protected function apiResponds(?array ...$responses): void
 {
  \MobipaidApi::$transport = function (string $url, string $method, array $headers, string $payload) use (&$responses): ?array {
   $this->apiCalls[] = ['url' => $url, 'method' => $method, 'headers' => $headers, 'payload' => $payload];
   $next = array_shift($responses);

   return null === $next ? null : ['status' => $next[0], 'body' => is_string($next[1]) ? $next[1] : json_encode($next[1])];
  };
 }

 protected function logFile(): string
 {
  return DIR_LOGS . 'mobipaid.log';
 }

 protected function log(): string
 {
  return is_file($this->logFile()) ? (string)file_get_contents($this->logFile()) : '';
 }
}
