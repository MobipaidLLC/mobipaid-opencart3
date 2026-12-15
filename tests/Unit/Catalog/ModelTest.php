<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit\Catalog;

use Mobipaid\OpenCart\Test\TestCase;

final class ModelTest extends TestCase
{
 /** Catalog model; typed by its base class, whose name admin does not share. */
 private \ModelMobipaidMobipaid $model;

 protected function setUp(): void
 {
  parent::setUp();
  $registry = $this->boot('catalog');
  $registry->get('load')->model('extension/payment/mobipaid');
  $this->model = $registry->get('model_extension_payment_mobipaid');
  $registry->get('config')->set('payment_mobipaid_access_key', 'mp_live_validkey');
 }

 public function test_method_uses_configured_title_logo_and_sort_order(): void
 {
  $config = $this->registry->get('config');
  $config->set('payment_mobipaid_title', 'Pay with card');
  $config->set('payment_mobipaid_sort_order', '3');

  $method = $this->model->getMethod(['country_id' => '5', 'zone_id' => '7'], 10.0);

  $this->assertSame('mobipaid', $method['code']);
  $this->assertSame('Pay with card', $method['title']);
  $this->assertSame(3, $method['sort_order']);
  $this->assertSame('<img src="catalog/view/theme/default/image/mobipaid/mobipaid.png" alt="Mobipaid" style="height:35px;" />', $method['logo']);
  $this->assertStringContainsString("country_id = '5' AND (zone_id = '7'", $this->db->lastQuery());
 }

 public function test_method_falls_back_to_translated_title_and_theme_logo(): void
 {
  $this->registry->get('config')->set('config_template', 'default');

  $method = $this->model->getMethod([], 1.0);

  $this->assertSame('Mobipaid', $method['title']);
  $this->assertStringContainsString('catalog/view/theme/default/image/mobipaid/mobipaid.png', $method['logo']);
 }

 public function test_method_respects_the_geo_zone(): void
 {
  $this->registry->get('config')->set('payment_mobipaid_geo_zone_id', '4');

  $this->assertSame([], $this->model->getMethod(['country_id' => 1, 'zone_id' => 2], 1.0));

  $this->db->on('/zone_to_geo_zone/', [['zone_to_geo_zone_id' => 1]]);
  $this->assertSame('mobipaid', $this->model->getMethod(['country_id' => 1, 'zone_id' => 2], 1.0)['code']);
 }

 public function test_order_status_ids_fall_back_to_opencart_defaults(): void
 {
  $this->assertSame(2, $this->model->getOrderStatusId('processing'));
  $this->assertSame(10, $this->model->getOrderStatusId('failed'));
  $this->assertSame(11, $this->model->getOrderStatusId('refund'));

  $this->registry->get('config')->set('payment_mobipaid_refund_status_id', '13');
  $this->assertSame(13, $this->model->getOrderStatusId('refund'));
 }

 public function test_info_is_logged_only_with_debug_but_warnings_always_redacted(): void
 {
  $this->model->log('hidden');
  $this->model->warning('Rejected key mp_live_abc', ['email' => 'a@b.c', 'id' => 1]);
  $this->registry->get('config')->set('payment_mobipaid_debug', '1');
  $this->model->log('shown');

  $log = $this->log();
  $this->assertStringNotContainsString('hidden', $log);
  $this->assertMatchesRegularExpression('/^\d{4}-\d\d-\d\d \d\d:\d\d:\d\d WARNING Rejected key mp_live_\[REDACTED\] \{"email":"\[REDACTED\]","id":1\}$/m', $log);
  $this->assertMatchesRegularExpression('/ INFO shown$/m', $log);
 }

 public function test_transaction_is_inserted_then_updated_with_escaped_values(): void
 {
  $this->model->saveTransaction('7', "oc-7'", 'abc');
  $this->assertSame("INSERT INTO `oc_payment_mobipaid_data` SET order_id = '7', transaction_id = 'oc-7\\'', secret_key = 'abc'", $this->db->lastQuery());

  $this->db->on('/FROM `oc_payment_mobipaid_data`/', [['order_id' => '7', 'transaction_id' => 'oc-7', 'secret_key' => 'abc']]);
  $this->model->saveTransaction(7, 'oc-7', 'def');
  $this->assertSame("UPDATE `oc_payment_mobipaid_data` SET transaction_id = 'oc-7', secret_key = 'def' WHERE order_id = '7'", $this->db->lastQuery());
  $this->assertSame(['order_id' => '7', 'transaction_id' => 'oc-7', 'secret_key' => 'abc'], $this->model->getPaymentMobipaidData('7 OR 1'));
  $this->assertStringContainsString("WHERE order_id = '7'", $this->db->lastQuery());
 }

 public function test_payment_result_is_saved_with_every_value_cast_or_escaped(): void
 {
  $this->model->saveOrder([
   'order_id' => '9x',
   'payment_id' => "p'1",
   'amount' => '12.5; DROP',
   'currency' => "US'D",
   'result' => "success'--",
  ]);

  $this->assertSame(
   "INSERT INTO `oc_payment_mobipaid_orders` SET order_id = '9', payment_id = 'p\\'1', amount = '12.5', currency = 'US\\'', result = 'success\\''",
   $this->db->lastQuery()
  );
  $this->assertFalse($this->model->getMobipaidOrder(9));
 }

 public function test_status_changes_other_than_refund_pass_through(): void
 {
  $this->assertSame(
   ['status' => true, 'order_status_id' => 5, 'successMessage' => 'text_success'],
   $this->model->refundPayment(['order_id' => 1], '5')
  );
  $this->assertSame([], $this->db->queries);
 }

 public function test_refund_needs_a_successful_payment(): void
 {
  $error = ['status' => false, 'order_status_id' => 11, 'errorMessage' => 'ERROR_MOBIPAID_REFUND_PAYMENT'];

  $this->assertSame($error, $this->model->refundPayment(['order_id' => 1], 11));

  $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => 1, 'order_id' => 1, 'payment_id' => 'p1', 'amount' => '5.0000', 'result' => 'failed']]);
  $this->assertSame($error, $this->model->refundPayment(['order_id' => 1], 11));

  $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => 1, 'order_id' => 1, 'payment_id' => '../x', 'amount' => '5.0000', 'result' => 'success']]);
  $this->assertSame($error, $this->model->refundPayment(['order_id' => 1], 11));
 }

 public function test_refunded_payment_is_not_refunded_twice(): void
 {
  $this->apiResponds();
  $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => 1, 'order_id' => 1, 'payment_id' => 'p1', 'amount' => '5.0000', 'result' => 'refunded']]);

  $result = $this->model->refundPayment(['order_id' => 1], 11);

  $this->assertSame(['status' => true, 'order_status_id' => 11, 'successMessage' => 'SUCCESS_MOBIPAID_REFUND_PAYMENT'], $result);
  $this->assertSame([], $this->apiCalls);
 }

 public function test_refund_calls_the_api_and_marks_the_payment(): void
 {
  $this->registry->get('config')->set('payment_mobipaid_debug', 1);
  $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => '4', 'order_id' => '1', 'payment_id' => 'p1', 'amount' => '5.5000', 'result' => 'success']]);
  $this->apiResponds([200, ['status' => 'refund']]);

  $result = $this->model->refundPayment(['order_id' => 1, 'email' => 'buyer@example.com'], 11);

  $this->assertSame(['status' => true, 'order_status_id' => 11, 'successMessage' => 'SUCCESS_MOBIPAID_REFUND_PAYMENT'], $result);
  $this->assertSame('https://live.mobipaid.io/v2/refunds/p1', $this->apiCalls[0]['url']);
  $this->assertSame('{"email":"buyer@example.com","amount":5.5}', $this->apiCalls[0]['payload']);
  $this->assertSame("UPDATE `oc_payment_mobipaid_orders` SET result = 'refunded' WHERE id = '4'", $this->db->lastQuery());
  $this->assertStringNotContainsString('buyer@example.com', $this->log());
 }

 public function test_failed_refund_keeps_the_payment_and_logs_a_warning(): void
 {
  $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => '4', 'order_id' => '1', 'payment_id' => 'p1', 'amount' => '5.5000', 'result' => 'success']]);
  $this->apiResponds([422, ['status' => 'error', 'message' => 'Amount too high']]);

  $result = $this->model->refundPayment(['order_id' => 1], 11);

  $this->assertSame(['status' => false, 'order_status_id' => 11, 'errorMessage' => 'FAILED_MOBIPAID_REFUND_PAYMENT'], $result);
  $this->assertStringContainsString('WARNING Mobipaid refund failed for order #1', $this->log());
  $this->assertStringNotContainsString('UPDATE', $this->db->lastQuery());
 }
}
