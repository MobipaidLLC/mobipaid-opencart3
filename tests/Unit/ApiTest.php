<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit;

use Mobipaid\OpenCart\Test\TestCase;

require_once MOBIPAID_SRC . '/catalog/controller/mobipaid/mobipaidapi.php';

final class ApiTest extends TestCase
{
 protected function setUp(): void
 {
  parent::setUp();
  \MobipaidApi::configure('mp_live_validkey');
 }

 public function test_configure_picks_the_host_from_the_key(): void
 {
  $this->assertSame('https://live.mobipaid.io/v2', \MobipaidApi::getApiUrl());

  \MobipaidApi::configure(' mp_test_validkey ');
  $this->assertSame('mp_test_validkey', \MobipaidApi::$access_key);
  $this->assertSame('https://test.mobipaid.io/v2', \MobipaidApi::getApiUrl());

  \MobipaidApi::configure(null);
  $this->assertSame('', \MobipaidApi::$access_key);
 }

 public function test_post_is_sent_once_as_json_with_bearer_key(): void
 {
  $this->apiResponds([201, ['result' => 'success', 'long_url' => 'https://pay.test/x']]);

  $response = \MobipaidApi::generatePosLink(['reference' => 'oc-1', 'name' => 'Café/1']);

  $this->assertSame(['response' => ['code' => 201], 'body' => ['result' => 'success', 'long_url' => 'https://pay.test/x']], $response);
  $this->assertCount(1, $this->apiCalls);
  $this->assertSame('https://live.mobipaid.io/v2/pos/generate-link', $this->apiCalls[0]['url']);
  $this->assertSame('POST', $this->apiCalls[0]['method']);
  $this->assertSame('{"reference":"oc-1","name":"Café/1"}', $this->apiCalls[0]['payload']);
  $this->assertContains('Authorization: Bearer mp_live_validkey', $this->apiCalls[0]['headers']);
  $this->assertContains('User-Agent: Mobipaid-OpenCart/1.1.0', $this->apiCalls[0]['headers']);
 }

 public function test_pos_link_update_is_a_single_put_with_json_body(): void
 {
  $this->apiResponds(null, [200, []]);

  $response = \MobipaidApi::updatePosLink(['currency' => ['ZAR']]);

  $this->assertSame(0, $response['response']['code']);
  $this->assertCount(1, $this->apiCalls);
  $this->assertSame('PUT', $this->apiCalls[0]['method']);
  $this->assertSame('https://live.mobipaid.io/v2/pos', $this->apiCalls[0]['url']);
  $this->assertSame('{"currency":["ZAR"]}', $this->apiCalls[0]['payload']);
 }

 public function test_default_pos_link_uses_given_currencies(): void
 {
  $this->apiResponds([200, []]);

  \MobipaidApi::createDefaultPosLink(['NAD']);

  $this->assertSame(['NAD'], json_decode($this->apiCalls[0]['payload'], true)['currency']);
 }

 public function test_failed_post_is_not_retried(): void
 {
  $this->apiResponds(null, [200, []]);

  $response = \MobipaidApi::doRefund('pay_1', ['amount' => 1.0]);

  $this->assertSame(0, $response['response']['code']);
  $this->assertSame('The Mobipaid API could not be reached.', $response['body']['message']);
  $this->assertCount(1, $this->apiCalls);
  $this->assertSame('https://live.mobipaid.io/v2/refunds/pay_1', $this->apiCalls[0]['url']);
 }

 public function test_get_is_retried_on_network_errors_429_and_5xx(): void
 {
  \MobipaidApi::$backoff_us = 1;
  $this->apiResponds(null, [429, []], [200, 'not json']);

  $response = \MobipaidApi::getPayment('pay_1');

  $this->assertSame(['response' => ['code' => 200], 'body' => []], $response);
  $this->assertCount(3, $this->apiCalls);
  $this->assertSame('', $this->apiCalls[0]['payload']);
 }

 public function test_get_gives_up_after_three_attempts(): void
 {
  $this->apiResponds([500, ['message' => 'down']], [502, []], [503, ['message' => 'still down']], [200, []]);

  $response = \MobipaidApi::getPayment('pay_1');

  $this->assertSame(['response' => ['code' => 503], 'body' => ['message' => 'still down']], $response);
  $this->assertCount(3, $this->apiCalls);
 }

 public function test_invalid_ids_urls_methods_and_keys_never_reach_the_network(): void
 {
  $this->apiResponds([200, []]);

  $this->assertSame('Invalid payment ID.', \MobipaidApi::doRefund('../x', [])['body']['message']);
  $this->assertSame('Invalid payment ID.', \MobipaidApi::getPayment('a b')['body']['message']);
  $refused = 'Refused to call a non-Mobipaid URL or method.';
  $this->assertSame($refused, \MobipaidApi::sendRequest('https://evil.test/v2')['body']['message']);
  $this->assertSame($refused, \MobipaidApi::sendRequest('http://live.mobipaid.io/v2')['body']['message']);
  $this->assertSame($refused, \MobipaidApi::sendRequest('https://live.mobipaid.io:8443/v2')['body']['message']);
  $this->assertSame($refused, \MobipaidApi::sendRequest('https://u@live.mobipaid.io/v2')['body']['message']);
  $this->assertSame($refused, \MobipaidApi::sendRequest('https://live.mobipaid.io/v2', [], 'DELETE')['body']['message']);

  \MobipaidApi::configure('bad key');
  $this->assertSame('Mobipaid access key is missing or invalid.', \MobipaidApi::getPayment('pay_1')['body']['message']);
  $this->assertSame([], $this->apiCalls);
 }

 public function test_allowed_urls(): void
 {
  $this->assertTrue(\MobipaidApi::isAllowedUrl('https://TEST.mobipaid.io/v2/pos'));
  $this->assertFalse(\MobipaidApi::isAllowedUrl('https://live.mobipaid.io.evil.test/'));
  $this->assertFalse(\MobipaidApi::isAllowedUrl('//'));
 }

 public function test_curl_transport_returns_null_on_network_errors(): void
 {
  $this->assertNull(\MobipaidApi::curlTransport('https://127.0.0.1:1/', 'POST', ['Accept: application/json'], '{}'));
  $this->assertNull(\MobipaidApi::curlTransport('http://127.0.0.1:1/', 'GET', [], ''));
 }
}
