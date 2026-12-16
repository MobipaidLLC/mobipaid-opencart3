<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit\Catalog;

use Mobipaid\OpenCart\Test\TestCase;

final class RefundEventTest extends TestCase
{
 private \ControllerExtensionPaymentMobipaid $controller;

 protected function setUp(): void
 {
  parent::setUp();
  require_once MOBIPAID_SRC . '/catalog/controller/extension/payment/mobipaid.php';
  $registry = $this->boot('catalog');
  $registry->get('config')->set('payment_mobipaid_access_key', 'mp_live_validkey');
  $registry->get('session')->data['api_id'] = 1;
  $registry->get('request')->get = ['order_id' => '42'];
  $registry->get('request')->post = ['order_status_id' => '11'];

  $this->orders->orders[42] = ['order_id' => '42', 'payment_code' => 'mobipaid', 'email' => 'buyer@example.com'];
  $this->controller = new \ControllerExtensionPaymentMobipaid($registry);
 }

 public function test_refund_status_refunds_the_payment_and_lets_opencart_save_it(): void
 {
  $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => '7', 'order_id' => '42', 'payment_id' => 'pay_9', 'amount' => '25.0000', 'result' => 'success']]);
  $this->apiResponds([200, ['status' => 'refund']]);

  $this->assertNull($this->fire());
  $this->assertSame('https://live.mobipaid.io/v2/refunds/pay_9', $this->apiCalls[0]['url']);
  $this->assertSame('', $this->registry->get('response')->output);
 }

 public function test_failed_refund_stops_the_status_change_with_an_error(): void
 {
  $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => '7', 'order_id' => '42', 'payment_id' => 'pay_9', 'amount' => '25.0000', 'result' => 'success']]);
  $this->apiResponds([422, ['status' => 'failed']]);

  $this->assertTrue($this->fire());

  $response = $this->registry->get('response');
  $this->assertSame(['Content-Type: application/json'], $response->headers);
  $this->assertSame(
   ['error' => 'Mobipaid could not refund the payment. Please check the Mobipaid log and try again.'],
   json_decode($response->output, true)
  );
 }

 public function test_other_requests_are_left_to_opencart(): void
 {
  $this->apiResponds();

  $this->registry->get('request')->post['order_status_id'] = '2';
  $this->assertNull($this->fire(), 'other status');

  $this->registry->get('request')->post['order_status_id'] = '11';
  $this->orders->orders[42]['payment_code'] = 'cod';
  $this->assertNull($this->fire(), 'other payment method');

  $this->registry->get('request')->get['order_id'] = '99';
  $this->assertNull($this->fire(), 'unknown order');

  unset($this->registry->get('session')->data['api_id']);
  $this->assertNull($this->fire(), 'no API session');

  $this->assertSame([], $this->apiCalls);
 }

 private function fire(): ?bool
 {
  $route = 'api/order/history';
  $data = [];

  return $this->controller->refundOnHistory($route, $data);
 }
}
