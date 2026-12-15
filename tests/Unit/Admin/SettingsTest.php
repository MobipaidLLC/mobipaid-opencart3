<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit\Admin;

use Mobipaid\OpenCart\Test\TestCase;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/** Admin and catalog declare classes with the same names, so each test runs alone. */
#[RunTestsInSeparateProcesses]
final class SettingsTest extends TestCase
{
 private \ControllerExtensionPaymentMobipaid $controller;

 protected function setUp(): void
 {
  parent::setUp();
  require_once MOBIPAID_SRC . '/admin/controller/extension/payment/mobipaid.php';
  $registry = $this->boot('admin');
  $registry->get('session')->data['user_token'] = 'tok';
  $this->controller = new \ControllerExtensionPaymentMobipaid($registry);
 }

 public function test_form_shows_saved_values_and_never_the_access_key(): void
 {
  $config = $this->registry->get('config');
  $config->set('payment_mobipaid_access_key', 'mp_live_savedkey');
  $config->set('payment_mobipaid_title', 'Card');
  $config->set('payment_mobipaid_failed_status_id', '1');
  $config->set('payment_mobipaid_sort_order', '');

  $this->controller->index();

  $view = $this->registry->get('load')->views[0];
  $data = $view['data'];
  $this->assertSame('extension/payment/mobipaid', $view['route']);
  $this->assertSame('view:extension/payment/mobipaid', $this->registry->get('response')->output);
  $this->assertSame('Mobipaid', $this->registry->get('document')->title);
  $this->assertTrue($data['access_key_saved']);
  $this->assertArrayNotHasKey('payment_mobipaid_access_key', $data);
  $this->assertStringNotContainsString('mp_live_savedkey', json_encode($data));
  $this->assertSame('Card', $data['payment_mobipaid_title']);
  $this->assertSame(2, $data['payment_mobipaid_processing_status_id']);
  $this->assertSame('1', $data['payment_mobipaid_failed_status_id']);
  $this->assertSame(11, $data['payment_mobipaid_refund_status_id']);
  $this->assertSame('', $data['payment_mobipaid_sort_order']);
  $this->assertSame('1.1.0', $data['version']);
  $this->assertSame('', $data['error_warning']);
  $this->assertSame('https://shop.test/index.php?route=extension/payment/mobipaid&amp;user_token=tok', $data['action']);
  $this->assertSame('https://shop.test/index.php?route=marketplace/extension&amp;user_token=tok&amp;type=payment', $data['cancel']);
  $this->assertCount(3, $data['breadcrumbs']);
  $this->assertSame('controller:common/header', $data['header']);
 }

 public function test_valid_settings_are_saved_without_unknown_fields(): void
 {
  $this->post([
   'payment_mobipaid_access_key' => ' mp_test_newkey123 ',
   'payment_mobipaid_title' => 'Card &amp; wallets',
   'payment_mobipaid_debug' => '1',
   'payment_mobipaid_status' => '1',
   'payment_mobipaid_geo_zone_id' => '3',
   'payment_mobipaid_sort_order' => '2',
   'config_admin_password' => 'evil',
  ]);

  $this->assertSame([
   'payment_mobipaid_title' => 'Card &amp; wallets',
   'payment_mobipaid_description' => '',
   'payment_mobipaid_access_key' => 'mp_test_newkey123',
   'payment_mobipaid_processing_status_id' => 2,
   'payment_mobipaid_failed_status_id' => 10,
   'payment_mobipaid_refund_status_id' => 11,
   'payment_mobipaid_debug' => 1,
   'payment_mobipaid_geo_zone_id' => 3,
   'payment_mobipaid_status' => 1,
   'payment_mobipaid_sort_order' => '2',
  ], $this->admin->saved['payment_mobipaid']);
  $this->assertSame('Success: You have modified the Mobipaid settings.', $this->registry->get('session')->data['success']);
  $this->assertSame('https://shop.test/index.php?route=marketplace/extension&user_token=tok&type=payment', $this->registry->get('response')->redirect);
  $this->assertStringContainsString('MODIFY `payment_id` VARCHAR(64)', $this->db->lastQuery());
 }

 public function test_empty_access_key_keeps_the_saved_key(): void
 {
  $this->registry->get('config')->set('payment_mobipaid_access_key', 'mp_live_savedkey');

  $this->post(['payment_mobipaid_access_key' => '']);

  $this->assertSame('mp_live_savedkey', $this->admin->saved['payment_mobipaid']['payment_mobipaid_access_key']);
  $this->assertSame(0, $this->admin->saved['payment_mobipaid']['payment_mobipaid_status']);
 }

 public function test_access_key_is_required_and_validated(): void
 {
  $this->post(['payment_mobipaid_access_key' => '']);
  $this->assertSame('Access Key is required.', $this->data()['error_access_key']);
  $this->assertSame('Warning: Please check the form carefully for errors.', $this->data()['error_warning']);

  $this->post(['payment_mobipaid_access_key' => "mp_live_x\r\nInjected: 1"]);
  $this->assertSame('The access key is not a valid Mobipaid access key.', $this->data(1)['error_access_key']);
  $this->assertSame([], $this->admin->saved);
 }

 public function test_order_statuses_geo_zone_and_sort_order_are_validated(): void
 {
  $this->post(['payment_mobipaid_refund_status_id' => '99']);
  $this->assertSame('Please select a valid order status.', $this->data()['error_order_status']);
  $this->assertSame('99', $this->data()['payment_mobipaid_refund_status_id']);

  $this->post(['payment_mobipaid_geo_zone_id' => '8']);
  $this->assertSame('Warning: Please check the form carefully for errors.', $this->data(1)['error_warning']);
  $this->assertSame('', $this->data(1)['error_order_status']);

  $this->post(['payment_mobipaid_sort_order' => '1; DROP']);
  $this->assertSame('Warning: Please check the form carefully for errors.', $this->data(2)['error_warning']);
  $this->assertSame([], $this->admin->saved);
 }

 public function test_users_without_modify_permission_cannot_save(): void
 {
  $this->registry->get('user')->canModify = false;

  $this->post([]);

  $this->assertSame('Warning: You do not have permission to modify Mobipaid.', $this->data()['error_warning']);
  $this->assertSame([], $this->admin->saved);
 }

 public function test_install_creates_innodb_tables_and_upgrades_old_ones(): void
 {
  $this->controller->install();

  $this->assertCount(3, $this->db->queries);
  $this->assertStringContainsString('CREATE TABLE IF NOT EXISTS `oc_payment_mobipaid_orders`', $this->db->queries[0]);
  $this->assertStringContainsString('ENGINE=InnoDB', $this->db->queries[0]);
  $this->assertStringContainsString('CREATE TABLE IF NOT EXISTS `oc_payment_mobipaid_data`', $this->db->queries[1]);
  $this->assertStringContainsString('ALTER TABLE `oc_payment_mobipaid_orders`', $this->db->queries[2]);
  $this->assertStringStartsWith('After installing the extension', $this->registry->get('language')->get('text_success'));
 }

 public function test_only_index_and_install_are_routable(): void
 {
  $public = array_map(
   static fn(\ReflectionMethod $m) => $m->getName(),
   (new \ReflectionClass(\ControllerExtensionPaymentMobipaid::class))->getMethods(\ReflectionMethod::IS_PUBLIC)
  );

  $this->assertSame(['index', 'install', '__construct', '__get', '__set'], $public);
 }

 /** Submit the settings form with valid defaults plus the given fields. */
 private function post(array $fields): void
 {
  $request = $this->registry->get('request');
  $request->server['REQUEST_METHOD'] = 'POST';
  $request->post = array_merge([
   'payment_mobipaid_access_key' => 'mp_live_validkey',
   'payment_mobipaid_processing_status_id' => '2',
   'payment_mobipaid_failed_status_id' => '10',
   'payment_mobipaid_refund_status_id' => '11',
   'payment_mobipaid_geo_zone_id' => '0',
   'payment_mobipaid_sort_order' => '',
  ], $fields);

  // OpenCart creates a new controller for every request.
  $this->controller = new \ControllerExtensionPaymentMobipaid($this->registry);
  $this->controller->index();
 }

 private function data(int $view = 0): array
 {
  return $this->registry->get('load')->views[$view]['data'];
 }
}
