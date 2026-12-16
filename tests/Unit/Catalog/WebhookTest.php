<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit\Catalog;

use Mobipaid\OpenCart\Test\TestCase;

final class WebhookTest extends TestCase
{
 private const SECRET = '0123456789abcdef0123456789abcdef';

 private string $bodyFile;

 /** Client IP of the next request; null sends none. */
 private ?string $ip = '203.0.113.9';

 protected function setUp(): void
 {
  parent::setUp();
  require_once MOBIPAID_SRC . '/catalog/controller/extension/payment/mobipaid.php';
  $this->boot('catalog');
  $this->bodyFile = (string)tempnam(sys_get_temp_dir(), 'mpbody');

  $this->orders->orders[42] = [
   'order_id' => '42',
   'payment_code' => 'mobipaid',
   'currency_code' => 'USD',
   'currency_value' => '1.00000000',
   'total' => '25.0000',
  ];
  $this->db->on('/FROM `oc_payment_mobipaid_data`/', [['order_id' => '42', 'transaction_id' => 'oc-42', 'secret_key' => self::SECRET]]);
 }

 protected function tearDown(): void
 {
  unlink($this->bodyFile);
  parent::tearDown();
 }

 public function test_paid_result_moves_the_order_to_the_paid_status(): void
 {
  $this->registry->get('config')->set('payment_mobipaid_debug', 1);

  $response = $this->send(['response' => json_encode($this->paymentResult())]);

  $this->assertSame(['HTTP/1.1 200 OK', 'Content-Type: text/plain; charset=utf-8'], $response->headers);
  $this->assertSame('OK', $response->output);
  $this->assertSame(
   [['order_id' => 42, 'status_id' => 2, 'comment' => 'Mobipaid payment successful (payment ID: pay_9).', 'notify' => false]],
   $this->orders->history
  );
  $this->assertSame(
   "INSERT INTO `oc_payment_mobipaid_orders` SET order_id = '42', payment_id = 'pay_9', amount = '25', currency = 'USD', result = 'success'",
   $this->db->lastQuery()
  );
  $this->assertStringContainsString('INFO Mobipaid webhook processed for order #42: payment successful', $this->log());
 }

 public function test_form_post_is_decoded_from_opencart_html_encoding(): void
 {
  $this->registry->get('config')->set('payment_mobipaid_processing_status_id', '15');
  $this->registry->get('request')->post['response'] = htmlspecialchars(json_encode($this->paymentResult()), ENT_COMPAT, 'UTF-8');

  $response = $this->send(null);

  $this->assertSame('OK', $response->output);
  $this->assertSame(15, $this->orders->history[0]['status_id']);
 }

 public function test_bare_result_object_is_accepted(): void
 {
  $this->assertSame('OK', $this->send($this->paymentResult())->output);
 }

 public function test_full_payment_result_with_nested_response_is_accepted(): void
 {
  $response = $this->send(['response' => json_encode([
   'status' => 'ACK',
   'response' => ['id' => 'pay_7', 'amount' => '25.00', 'currency' => 'usd'],
  ])]);

  $this->assertSame('OK', $response->output);
  $this->assertSame('Mobipaid payment successful (payment ID: pay_7).', $this->orders->history[0]['comment']);
 }

 public function test_amount_is_compared_at_the_currency_decimal_places(): void
 {
  $this->orders->orders[42]['currency_code'] = 'JPY';
  $this->orders->orders[42]['total'] = '2500.0000';
  $this->registry->get('currency')->decimals['JPY'] = 0;
  $result = ['result' => 'ACK', 'payment_id' => 'pay_9', 'amount' => '2500.4', 'currency' => 'JPY'];
  $token = \MobipaidSecurity::webhookToken('42', 'JPY', 'oc-42', self::SECRET);

  $response = $this->send($result, ['order_id' => '42', 'mp_token' => $token]);

  $this->assertSame('OK', $response->output);
 }

 public function test_failed_result_moves_the_order_to_the_failed_status(): void
 {
  $response = $this->send(['response' => json_encode([
   'result' => 'nok',
   'payment_id' => ['x'],
   'amount' => 25,
   'currency' => 'usd',
   'result_description' => '<i>Card declined</i>',
  ])]);

  $this->assertSame('OK', $response->output);
  $this->assertSame(10, $this->orders->history[0]['status_id']);
  $this->assertSame('Mobipaid payment failed. Card declined', $this->orders->history[0]['comment']);
  $this->assertStringContainsString("payment_id = '', amount = '25', currency = 'USD', result = 'failed'", $this->db->lastQuery());
 }

 public function test_paid_or_refunded_orders_are_never_changed_again(): void
 {
  foreach (['success', 'refunded'] as $result) {
   $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => 1, 'result' => $result]]);
   $this->assertSame('OK', $this->send(['response' => json_encode(['result' => 'NOK', 'amount' => '25.00', 'currency' => 'USD'])])->output);
  }

  $this->assertSame([], $this->orders->history);
 }

 public function test_order_retried_after_a_failed_payment_can_still_be_paid(): void
 {
  $this->db->on('/FROM `oc_payment_mobipaid_orders`/', [['id' => 1, 'result' => 'failed']]);

  $this->assertSame('OK', $this->send(['response' => json_encode($this->paymentResult())])->output);
  $this->assertSame(2, $this->orders->history[0]['status_id']);
 }

 public function test_amount_currency_and_payment_id_must_match(): void
 {
  $cases = [
   ['amount' => '24.99'],
   ['currency' => 'EUR'],
   ['amount' => 'abc'],
   ['payment_id' => "pay'9"],
  ];

  foreach ($cases as $override) {
   $this->assertSame('Unprocessable Entity', $this->send(array_merge($this->paymentResult(), $override))->output);
  }

  $this->assertSame([], $this->orders->history);
  $this->assertStringContainsString('amount or currency does not match', $this->log());
  $this->assertStringContainsString('missing or malformed payment ID', $this->log());
 }

 public function test_order_update_errors_ask_mobipaid_to_retry(): void
 {
  $this->orders->historyError = new \Exception('Deadlock');

  $response = $this->send($this->paymentResult());

  $this->assertSame(['HTTP/1.1 500 Internal Server Error', 'Content-Type: text/plain; charset=utf-8'], $response->headers);
  $this->assertStringContainsString('WARNING Mobipaid could not update order #42: Deadlock', $this->log());
 }

 public function test_invalid_tokens_and_unknown_orders_are_forbidden(): void
 {
  $token = $this->token();
  $requests = [
   ['order_id' => '42', 'mp_token' => str_repeat('0', 64)],
   ['order_id' => '42', 'mp_token' => strtoupper($token)],
   ['order_id' => '42'],
   ['order_id' => '43', 'mp_token' => $token],
   ['order_id' => '42 OR 1=1', 'mp_token' => $token],
   ['mp_token' => $token],
  ];

  foreach ($requests as $get) {
   $this->assertSame('Forbidden', $this->send($this->paymentResult(), $get)->output);
  }

  $this->orders->orders[42]['payment_code'] = 'cod';
  $this->assertSame('Forbidden', $this->send($this->paymentResult())->output);

  $this->assertSame([], $this->orders->history);
  $this->assertStringContainsString('WARNING Mobipaid webhook rejected from 203.0.113.9: unknown order or invalid token', $this->log());
 }

 public function test_orders_without_a_stored_secret_are_forbidden(): void
 {
  $this->db->on('/FROM `oc_payment_mobipaid_data`/', [['order_id' => '42', 'transaction_id' => '', 'secret_key' => '']]);
  $this->assertSame('Forbidden', $this->send($this->paymentResult())->output);

  $this->db->on('/FROM `oc_payment_mobipaid_data`/', []);
  $this->assertSame('Forbidden', $this->send($this->paymentResult())->output);
 }

 public function test_repeated_failures_are_rate_limited_per_ip(): void
 {
  for ($i = 0; $i < 20; $i++) {
   $this->send($this->paymentResult(), ['order_id' => '42', 'mp_token' => 'bad']);
  }

  $this->assertSame('Too Many Requests', $this->send($this->paymentResult())->output);
  $this->assertStringContainsString('too many failed attempts from 203.0.113.9', $this->log());

  $this->ip = '198.51.100.1';
  $this->assertSame('OK', $this->send($this->paymentResult())->output);
 }

 public function test_failures_older_than_the_window_are_forgotten(): void
 {
  $cache = $this->registry->get('cache');
  $key = 'mobipaid.ratelimit.' . hash('sha256', '203.0.113.9');
  $cache->set($key, ['count' => 50, 'until' => time() - 1]);

  $this->assertSame('Forbidden', $this->send($this->paymentResult(), ['order_id' => '42', 'mp_token' => 'bad'])->output);
  $this->assertSame(1, $cache->get($key)['count']);
 }

 public function test_oversized_and_malformed_bodies_are_rejected(): void
 {
  $this->assertSame('Payload Too Large', $this->sendRaw(str_repeat('a', 65537))->output);
  $this->assertSame('Bad Request', $this->sendRaw('{"response": "not json"}')->output);
  $this->assertSame('Bad Request', $this->sendRaw('')->output);
  $this->assertSame('Bad Request', $this->sendRaw('"text"')->output);
  $this->assertSame([], $this->orders->history);
 }

 public function test_unknown_client_ip_is_still_limited(): void
 {
  $this->ip = null;

  $this->assertSame('OK', $this->send($this->paymentResult())->output);
  $this->assertSame(['mobipaid.ratelimit.' . hash('sha256', 'unknown')], array_keys($this->failAndReadCache()));
 }

 private function paymentResult(): array
 {
  return ['result' => 'ACK', 'payment_id' => 'pay_9', 'amount' => '25.00', 'currency' => 'USD'];
 }

 private function token(): string
 {
  return \MobipaidSecurity::webhookToken('42', 'USD', 'oc-42', self::SECRET);
 }

 /** Post a JSON body (null = no body) to the webhook. */
 private function send(?array $body, ?array $get = null): \Response
 {
  return $this->sendRaw(null === $body ? '' : (string)json_encode($body), $get);
 }

 private function failAndReadCache(): array
 {
  $this->send($this->paymentResult(), ['order_id' => '42', 'mp_token' => 'bad']);

  return $this->registry->get('cache')->data;
 }

 private function sendRaw(string $body, ?array $get = null): \Response
 {
  $request = $this->registry->get('request');
  $request->get = $get ?? ['order_id' => '42', 'mp_token' => $this->token()];
  $request->server = null === $this->ip ? [] : ['REMOTE_ADDR' => $this->ip];
  file_put_contents($this->bodyFile, $body);

  $response = new \Response();
  $this->registry->set('response', $response);
  /** @var \ControllerMobipaid $controller Catalog controller; admin has a class of the same name. */
  $controller = new \ControllerExtensionPaymentMobipaid($this->registry);
  (new \ReflectionProperty($controller, 'input_stream'))->setValue($controller, $this->bodyFile);
  $controller->callback();

  return $response;
 }
}
