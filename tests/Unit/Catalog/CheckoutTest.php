<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit\Catalog;

use Mobipaid\OpenCart\Test\TestCase;

final class CheckoutTest extends TestCase
{
 private \ControllerCheckoutMobipaid $controller;

 protected function setUp(): void
 {
  parent::setUp();
  require_once MOBIPAID_SRC . '/catalog/controller/extension/payment/mobipaid.php';
  require_once MOBIPAID_SRC . '/catalog/controller/checkout/mobipaid.php';
  $registry = $this->boot('catalog');
  $this->controller = new \ControllerCheckoutMobipaid($registry);

  $registry->get('config')->set('payment_mobipaid_access_key', 'mp_test_validkey');
  $registry->get('cart')->products = [
   ['product_id' => 1, 'quantity' => 1, 'minimum' => 2],
   ['product_id' => 1, 'quantity' => 1, 'minimum' => 2],
   ['product_id' => 2, 'quantity' => 1, 'minimum' => 1],
  ];
  $registry->get('session')->data = ['order_id' => 42, 'payment_method' => ['code' => 'mobipaid']];
  $this->orders->orders[42] = [
   'order_id' => '42',
   'payment_code' => 'mobipaid',
   'currency_code' => 'EUR',
   'currency_value' => '0.50000000',
   'total' => '30.0000',
  ];
  $this->catalog->orderProducts = [
   ['product_id' => '1', 'name' => 'Caf&eacute; &amp; Co', 'quantity' => '2', 'price' => '10.0000', 'tax' => '2.0000'],
   ['product_id' => '3', 'name' => 'Gone', 'quantity' => '1', 'price' => '6.0000', 'tax' => '0.0000'],
  ];
  $this->catalog->products = [1 => ['sku' => 'SKU&amp;1']];
 }

 public function test_customer_is_redirected_to_the_payment_link(): void
 {
  $this->apiResponds([200, ['result' => 'success', 'long_url' => 'https://pay.mobipaid.io/p/abc']]);

  $this->controller->index();

  $this->assertSame('https://pay.mobipaid.io/p/abc', $this->registry->get('response')->redirect);
  $this->assertSame('https://test.mobipaid.io/v2/pos/generate-link', $this->apiCalls[0]['url']);

  $body = json_decode($this->apiCalls[0]['payload'], true);
  $this->assertSame('oc-42', $body['reference']);
  $this->assertSame('DB', $body['payment_type']);
  $this->assertSame('EUR', $body['currency']);
  $this->assertSame(15, $body['amount']);
  $this->assertSame([
   ['name' => 'Café & Co', 'sku' => 'SKU&1', 'qty' => 2, 'unit_price' => 6],
   ['name' => 'Gone', 'sku' => '-', 'qty' => 1, 'unit_price' => 3],
  ], $body['cart_items']);
  $this->assertSame('https://shop.test/index.php?route=checkout/checkout', $body['cancel_url']);
  $this->assertSame('https://shop.test/index.php?route=checkout/success', $body['return_url']);

  $secret = $this->savedSecret();
  $token = \MobipaidSecurity::webhookToken('42', 'EUR', 'oc-42', $secret);
  $this->assertSame(
   'https://shop.test/index.php?route=extension/payment/mobipaid/callback&mp_token=' . $token . '&order_id=42',
   $body['response_url']
  );
 }

 public function test_payment_link_errors_send_the_customer_back_with_a_fixed_message(): void
 {
  $this->apiResponds([400, ['result' => 'failed', 'message' => '<b>Currency</b> not enabled']]);

  $this->controller->index();

  $this->assertSame('https://shop.test/index.php?route=checkout/checkout', $this->registry->get('response')->redirect);
  $this->assertSame(
   'We could not start your Mobipaid payment. Please try again or choose another payment method.',
   $this->registry->get('session')->data['error']
  );
  $this->assertStringContainsString('WARNING Mobipaid payment link failed for order #42 {"code":400,"message":"Currency not enabled"}', $this->log());
 }

 public function test_unsupported_currency_gets_its_own_message(): void
 {
  $this->apiResponds([422, ['result' => 'failed', 'error_field' => 'currency', 'error_message' => 'Currency not supported']]);

  $this->controller->index();

  $this->assertSame(
   'We are sorry, this currency is not supported. Please choose another currency or contact us.',
   $this->registry->get('session')->data['error']
  );
 }

 public function test_non_https_payment_links_are_refused(): void
 {
  $this->apiResponds([200, ['result' => 'success', 'long_url' => 'javascript:alert(1)']]);

  $this->controller->index();

  $this->assertSame('https://shop.test/index.php?route=checkout/checkout', $this->registry->get('response')->redirect);
  $this->assertStringContainsString('{"code":200,"message":""}', $this->log());
 }

 public function test_session_must_hold_a_mobipaid_order(): void
 {
  $this->apiResponds();
  $session = $this->registry->get('session');

  $session->data['payment_method']['code'] = 'cod';
  $this->controller->index();
  $this->assertSame('https://shop.test/index.php?route=checkout/checkout', $this->registry->get('response')->redirect);

  $session->data = ['payment_method' => ['code' => 'mobipaid'], 'order_id' => 99];
  $this->controller->index();
  $this->assertSame('https://shop.test/index.php?route=checkout/checkout', $this->registry->get('response')->redirect);
  $this->assertSame([], $this->apiCalls);
 }

 public function test_cart_must_be_payable(): void
 {
  $cart = $this->registry->get('cart');
  $response = $this->registry->get('response');

  $cart->products[] = ['product_id' => 4, 'quantity' => 1, 'minimum' => 3];
  $this->controller->index();
  $this->assertSame('http://shop.test/index.php?route=checkout/cart', $response->redirect);

  $cart->products = [];
  $response->redirect = null;
  $this->controller->index();
  $this->assertSame('http://shop.test/index.php?route=checkout/cart', $response->redirect);

  $cart->products = [['product_id' => 2, 'quantity' => 1, 'minimum' => 1]];
  $cart->stock = false;
  $response->redirect = null;
  $this->controller->index();
  $this->assertSame('http://shop.test/index.php?route=checkout/cart', $response->redirect);
 }

 public function test_vouchers_and_stock_checkout_allow_payment(): void
 {
  $this->apiResponds([200, ['result' => 'success', 'long_url' => 'https://pay.mobipaid.io/p/v']]);
  $this->registry->get('cart')->products = [];
  $this->registry->get('cart')->stock = false;
  $this->registry->get('config')->set('config_stock_checkout', 1);
  $this->registry->get('session')->data['vouchers'] = [['amount' => 5]];

  $this->controller->index();

  $this->assertSame('https://pay.mobipaid.io/p/v', $this->registry->get('response')->redirect);
 }

 public function test_confirm_button_posts_to_the_checkout_route(): void
 {
  $this->registry->get('config')->set('payment_mobipaid_description', 'Card, Apple Pay and more');
  $controller = new \ControllerExtensionPaymentMobipaid($this->registry);

  $this->assertSame('view:extension/payment/mobipaid/confirm', $controller->index());
  $this->assertSame([
   'button_confirm' => 'button_confirm',
   'description' => 'Card, Apple Pay and more',
   'action' => 'https://shop.test/index.php?route=checkout/mobipaid',
  ], $this->registry->get('load')->views[0]['data']);
 }

 public function test_only_index_and_callback_are_routable(): void
 {
  $public = array_map(
   static fn(\ReflectionMethod $m) => $m->getName(),
   (new \ReflectionClass(\ControllerMobipaid::class))->getMethods(\ReflectionMethod::IS_PUBLIC)
  );

  $this->assertSame(['index', 'callback', '__construct', '__get', '__set'], $public);
 }

 private function savedSecret(): string
 {
  foreach ($this->db->queries as $sql) {
   if (preg_match("/secret_key = '([a-f0-9]{32})'/", $sql, $m)) {
    return $m[1];
   }
  }
  $this->fail('No secret was saved.');
 }
}
