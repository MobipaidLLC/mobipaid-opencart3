<?php

/**
 * Copyright © Mobipaid.
 * Licensed under the GNU General Public License v3.0 or later; see LICENSE.
 */

require_once __DIR__ . '/mobipaidapi.php';

/**
 * Shared catalog controller of the Mobipaid payment method.
 *
 * Creates the hosted payment link for the order in the session and applies
 * the signed payment webhook; only index() and callback() are routable.
 *
 * @since 1.0.0
 */
class ControllerMobipaid extends Controller
{
 /**
  * Largest webhook body accepted, in bytes.
  */
 public const MAX_BODY_BYTES = 65536;

 /**
  * Failed webhook attempts allowed per IP within the window.
  */
 public const MAX_FAILURES = 20;

 /**
  * Length of the failure window in seconds.
  */
 public const FAILURE_WINDOW = 900;

 /**
  * Reason phrases of the HTTP statuses the webhook answers with.
  */
 private const STATUS_TEXT = [
  200 => 'OK',
  400 => 'Bad Request',
  403 => 'Forbidden',
  413 => 'Payload Too Large',
  422 => 'Unprocessable Entity',
  429 => 'Too Many Requests',
  500 => 'Internal Server Error',
 ];

 /**
  * Payment method code, set by the routed controllers.
  *
  * @var string
  */
 protected $code = '';

 /**
  * Stream the webhook body is read from.
  * Tests point it at a file.
  *
  * @var string
  */
 protected $input_stream = 'php://input';

 /**
  * Send the customer to the Mobipaid payment page.
  *
  * The cart and the payment method of the session order are checked first;
  * on any error the customer goes back to the checkout with a message.
  *
  * @return void
  */
 public function index()
 {
  $hasItems = $this->cart->hasProducts() || !empty($this->session->data['vouchers']);
  $hasStock = $this->cart->hasStock() || $this->config->get('config_stock_checkout');

  if (!$hasItems || !$hasStock || !$this->hasMinimumQuantities()) {
   $this->response->redirect($this->url->link('checkout/cart'));
   return;
  }

  $this->load->language('extension/payment/mobipaid');
  $orderId = (int)($this->session->data['order_id'] ?? 0);
  $method = (string)($this->session->data['payment_method']['code'] ?? '');
  $link = ($orderId > 0 && $method === $this->code)
   ? $this->createPaymentUrl($orderId)
   : ['url' => null, 'error' => 'ERROR_PAYMENT_LINK'];

  if (null === $link['url']) {
   $this->redirectError($link['error']);
   return;
  }

  $this->response->redirect($link['url']);
 }

 /**
  * Authenticate the payment webhook and apply the result.
  *
  * Rate limited per IP and size limited; the order is trusted only after the
  * HMAC token in the URL matches. Mobipaid retries on 500 only.
  *
  * @return void
  */
 public function callback()
 {
  $this->load->language('extension/payment/mobipaid');
  $this->load->model('mobipaid/mobipaid');
  $this->load->model('checkout/order');
  $log = $this->model_mobipaid_mobipaid;
  $clientIp = (string)($this->request->server['REMOTE_ADDR'] ?? 'unknown');

  if ($this->isRateLimited($clientIp)) {
   $log->warning('Mobipaid webhook rejected: too many failed attempts from ' . $clientIp);
   $this->respond(429);
   return;
  }

  $body = (string)file_get_contents($this->input_stream, false, null, 0, self::MAX_BODY_BYTES + 1);
  if (strlen($body) > self::MAX_BODY_BYTES) {
   $log->warning('Mobipaid webhook rejected: body larger than ' . self::MAX_BODY_BYTES . ' bytes');
   $this->respond(413);
   return;
  }

  $order = $this->authenticate();
  if (null === $order) {
   $this->recordFailure($clientIp);
   $log->warning('Mobipaid webhook rejected from ' . $clientIp . ': unknown order or invalid token');
   $this->respond(403);
   return;
  }

  $payload = $this->parsePayload($body);
  if (null === $payload) {
   $log->warning('Mobipaid webhook rejected for order #' . $order['order_id'] . ': payload is not valid JSON');
   $this->respond(400);
   return;
  }

  $log->log('Mobipaid webhook received for order #' . $order['order_id'], $payload);
  $this->respond($this->applyResult($order, $this->normalisePayload($payload)));
 }

 /**
  * Render the confirm button of the checkout page.
  *
  * Shows the configured description above a button that posts
  * to the checkout route of this payment method.
  *
  * @return string Confirm button HTML.
  */
 protected function confirmHtml()
 {
  $this->load->language('extension/payment/mobipaid');

  $data['button_confirm'] = $this->language->get('button_confirm');
  $data['description'] = (string)$this->config->get('payment_' . $this->code . '_description');
  $data['action'] = $this->url->link('checkout/' . $this->code, '', true);

  return $this->load->view('extension/payment/mobipaid/confirm', $data);
 }

 /**
  * Create the Mobipaid payment link of an order.
  *
  * A new reference secret is stored for every attempt, so only the latest
  * link can update the order; the link must be an https URL.
  *
  * @param int $orderId Order ID from the session.
  * @return array{url: ?string, error: string} Payment page URL, or null and the language key of the error.
  */
 private function createPaymentUrl(int $orderId): array
 {
  $this->load->model('mobipaid/mobipaid');
  $this->load->model('checkout/order');
  $order = $this->model_checkout_order->getOrder($orderId);

  if (!$order) {
   return ['url' => null, 'error' => 'ERROR_PAYMENT_LINK'];
  }

  $currency = (string)$order['currency_code'];
  $reference = 'oc-' . $orderId;
  $secret = MobipaidSecurity::generateSecret();
  $this->model_mobipaid_mobipaid->saveTransaction($orderId, $reference, $secret);
  $token = MobipaidSecurity::webhookToken((string)$orderId, $currency, $reference, $secret);

  $body = [
   'reference' => $reference,
   'payment_type' => 'DB',
   'currency' => $currency,
   'amount' => $this->orderAmount($order, $order['total']),
   'cart_items' => $this->getCartItems($order),
   'cancel_url' => $this->link('checkout/checkout', ''),
   'return_url' => $this->link('checkout/success', ''),
   'response_url' => $this->link(
    'extension/payment/' . $this->code . '/callback',
    'mp_token=' . $token . '&order_id=' . $orderId
   ),
  ];

  MobipaidApi::configure($this->config->get('payment_mobipaid_access_key'));
  $response = MobipaidApi::generatePosLink($body);
  $this->model_mobipaid_mobipaid->log('Mobipaid payment link response for order #' . $orderId, $response);
  $url = $response['body']['long_url'] ?? '';

  if ('success' === ($response['body']['result'] ?? '') && MobipaidSecurity::isHttpsUrl($url)) {
   return ['url' => $url, 'error' => ''];
  }

  $this->model_mobipaid_mobipaid->warning('Mobipaid payment link failed for order #' . $orderId, [
   'code' => $response['response']['code'],
   'message' => MobipaidSecurity::plainText($response['body']['message'] ?? ''),
  ]);

  $isCurrencyError = 'currency' === ($response['body']['error_field'] ?? '');

  return ['url' => null, 'error' => $isCurrencyError ? 'ERROR_CURRENCY' : 'ERROR_PAYMENT_LINK'];
 }

 /**
  * Send the customer back to the checkout with an error.
  *
  * A fixed translated message is shown, so nothing
  * from the gateway is ever rendered as HTML.
  *
  * @param string $key Language key of the message.
  * @return void
  */
 private function redirectError(string $key)
 {
  $this->session->data['error'] = $this->language->get($key);
  $this->response->redirect($this->url->link('checkout/checkout', '', true));
 }

 /**
  * Tell whether every product meets its minimum quantity.
  *
  * Quantities of the same product in different options
  * are added up, as OpenCart's own checkout does.
  *
  * @return bool True when the cart can be paid.
  */
 private function hasMinimumQuantities(): bool
 {
  $totals = [];
  $products = $this->cart->getProducts();

  foreach ($products as $product) {
   $totals[$product['product_id']] = ($totals[$product['product_id']] ?? 0) + $product['quantity'];
  }

  foreach ($products as $product) {
   if ($product['minimum'] > $totals[$product['product_id']]) {
    return false;
   }
  }

  return true;
 }

 /**
  * Build the cart items sent with the payment link.
  *
  * Unit prices include tax and are converted to the order currency;
  * names are decoded from the HTML entities OpenCart stores.
  *
  * @param array $order Order from checkout/order getOrder().
  * @return array Cart items with name, sku, qty and unit_price.
  */
 private function getCartItems(array $order): array
 {
  $this->load->model('account/order');
  $this->load->model('catalog/product');

  $items = [];
  foreach ($this->model_account_order->getOrderProducts($order['order_id']) as $item) {
   $product = $this->model_catalog_product->getProduct($item['product_id']);
   $sku = trim((string)($product['sku'] ?? ''));

   $items[] = [
    'name' => html_entity_decode((string)$item['name'], ENT_QUOTES, 'UTF-8'),
    'sku' => '' !== $sku ? html_entity_decode($sku, ENT_QUOTES, 'UTF-8') : '-',
    'qty' => (int)$item['quantity'],
    'unit_price' => $this->orderAmount($order, (float)$item['price'] + (float)$item['tax']),
   ];
  }

  return $items;
 }

 /**
  * Convert an amount to the order currency.
  *
  * Uses the currency value saved on the order, so the amount
  * matches what the customer saw at checkout.
  *
  * @param array $order Order from checkout/order getOrder().
  * @param mixed $amount Amount in the store's default currency.
  * @return float Amount in the order currency.
  */
 private function orderAmount(array $order, $amount): float
 {
  return (float)$this->currency->format($amount, $order['currency_code'], $order['currency_value'], false);
 }

 /**
  * Build an absolute https store URL with plain ampersands.
  *
  * OpenCart encodes & as &amp; for HTML; URLs sent to
  * the API must use the plain character.
  *
  * @param string $route Route.
  * @param string $args Query string.
  * @return string Absolute URL.
  */
 private function link(string $route, string $args): string
 {
  return html_entity_decode($this->url->link($route, $args, true), ENT_QUOTES, 'UTF-8');
 }

 /**
  * Load the order a webhook is for and check its token.
  *
  * The order must use this payment method and have a stored attempt;
  * the token is compared in constant time.
  *
  * @return array|null Order, or null when it is unknown or the token is wrong.
  */
 private function authenticate(): ?array
 {
  $orderId = $this->request->get['order_id'] ?? '';
  $order = MobipaidSecurity::isValidOrderId($orderId)
   ? $this->model_checkout_order->getOrder((int)$orderId)
   : false;

  if (!$order || $this->code !== ($order['payment_code'] ?? '')) {
   return null;
  }

  $attempt = $this->model_mobipaid_mobipaid->getPaymentMobipaidData($order['order_id']);
  if (!$attempt || '' === (string)$attempt['secret_key']) {
   return null;
  }

  $expected = MobipaidSecurity::webhookToken(
   (string)$order['order_id'],
   (string)$order['currency_code'],
   (string)$attempt['transaction_id'],
   (string)$attempt['secret_key']
  );

  return MobipaidSecurity::verifyWebhookToken($this->request->get['mp_token'] ?? null, $expected) ? $order : null;
 }

 /**
  * Apply an authenticated payment result to its order.
  *
  * Amount (at the currency's decimal places) and currency must match the order,
  * and a paid order is never changed again, so replayed webhooks are safe.
  *
  * @param array $order Order from checkout/order getOrder().
  * @param array $result Normalised payment result.
  * @return int HTTP status: 200, 422 or 500.
  */
 private function applyResult(array $order, array $result): int
 {
  $log = $this->model_mobipaid_mobipaid;
  $orderId = (int)$order['order_id'];
  $decimals = (int)$this->currency->getDecimalPlace((string)$order['currency_code']);
  $isMatch = strtoupper((string)$order['currency_code']) === $result['currency']
   && MobipaidSecurity::amountsMatch($result['amount'], $this->orderAmount($order, $order['total']), $decimals);

  if (!$isMatch) {
   $log->warning('Mobipaid webhook rejected for order #' . $orderId . ': amount or currency does not match');
   return 422;
  }

  $previous = $log->getMobipaidOrder($orderId);
  if ($previous && in_array($previous['result'], ['success', 'refunded'], true)) {
   $log->log('Mobipaid webhook ignored for order #' . $orderId . ': order is already paid');
   return 200;
  }

  $isPaid = 'ACK' === $result['status'];
  if ($isPaid && !MobipaidSecurity::isValidPaymentId($result['payment_id'])) {
   $log->warning('Mobipaid webhook rejected for order #' . $orderId . ': missing or malformed payment ID');
   return 422;
  }

  $paymentId = MobipaidSecurity::isValidPaymentId($result['payment_id']) ? $result['payment_id'] : '';
  $comment = $isPaid
   ? sprintf($this->language->get('TEXT_PAYMENT_SUCCESS'), $paymentId)
   : trim($this->language->get('TEXT_PAYMENT_FAILED') . ' ' . $result['message']);

  try {
   $log->saveOrder([
    'order_id' => $orderId,
    'payment_id' => $paymentId,
    'amount' => $result['amount'],
    'currency' => $result['currency'],
    'result' => $isPaid ? 'success' : 'failed',
   ]);

   $statusId = $log->getOrderStatusId($isPaid ? 'processing' : 'failed');
   $this->model_checkout_order->addOrderHistory($orderId, $statusId, $comment, false);
  } catch (\Exception $e) {
   $log->warning('Mobipaid could not update order #' . $orderId . ': ' . $e->getMessage());
   return 500;
  }

  $log->log('Mobipaid webhook processed for order #' . $orderId . ': payment ' . ($isPaid ? 'successful' : 'failed'));

  return 200;
 }

 /**
  * Read the payment result from the request.
  *
  * Mobipaid posts {"response": "<JSON string>"} as form data or JSON;
  * a body that is the result object itself is accepted too.
  *
  * @param string $body Raw request body.
  * @return array|null Decoded payload, or null when it is not a JSON object.
  */
 private function parsePayload(string $body): ?array
 {
  $response = $this->request->post['response'] ?? null;

  if (is_string($response)) {
   // OpenCart HTML-encodes every POST value; the webhook JSON needs the raw text.
   $response = html_entity_decode($response, ENT_QUOTES, 'UTF-8');
  } elseif ('' !== $body) {
   $decoded = json_decode($body, true, 32);
   $response = is_array($decoded) && array_key_exists('response', $decoded) ? $decoded['response'] : $decoded;
  }

  if (is_string($response)) {
   $response = json_decode($response, true, 32);
  }

  return is_array($response) ? $response : null;
 }

 /**
  * Pick the payment fields out of the webhook payload.
  *
  * Top-level fields win over the nested `response` object; non-scalar values are dropped,
  * status and currency are upper-cased and the message is reduced to plain text.
  *
  * @param array $payload Decoded payload.
  * @return array Normalised result with status, payment_id, currency, amount and message.
  */
 private function normalisePayload(array $payload): array
 {
  $nested = is_array($payload['response'] ?? null) ? $payload['response'] : [];

  return [
   'status' => strtoupper($this->scalar($payload['status'] ?? $payload['result'] ?? '')),
   'payment_id' => $this->scalar($payload['payment_id'] ?? $nested['id'] ?? ''),
   'currency' => strtoupper($this->scalar($payload['currency'] ?? $nested['currency'] ?? '')),
   'amount' => $this->scalar($payload['amount'] ?? $nested['amount'] ?? ''),
   'message' => MobipaidSecurity::plainText($payload['message'] ?? $payload['result_description'] ?? ''),
  ];
 }

 /**
  * Turn a payload value into a trimmed string.
  *
  * Arrays and objects become an empty string, so they
  * can never reach the order as data.
  *
  * @param mixed $value Payload value.
  * @return string Trimmed string.
  */
 private function scalar($value): string
 {
  return is_scalar($value) ? trim((string)$value) : '';
 }

 /**
  * Tell whether an IP has reached its webhook failure limit.
  *
  * Failures are counted in the OpenCart cache, so they
  * are shared by every PHP worker of the store.
  *
  * @param string $clientIp Client IP address.
  * @return bool True when the request must be refused.
  */
 private function isRateLimited(string $clientIp): bool
 {
  $entry = $this->cache->get($this->rateLimitKey($clientIp));

  return is_array($entry) && $entry['until'] > time() && $entry['count'] >= self::MAX_FAILURES;
 }

 /**
  * Record one failed webhook attempt for an IP.
  *
  * The window restarts with each failure, so a client that
  * keeps failing stays blocked.
  *
  * @param string $clientIp Client IP address.
  * @return void
  */
 private function recordFailure(string $clientIp)
 {
  $key = $this->rateLimitKey($clientIp);
  $entry = $this->cache->get($key);
  $count = (is_array($entry) && $entry['until'] > time()) ? $entry['count'] : 0;

  $this->cache->set($key, ['count' => $count + 1, 'until' => time() + self::FAILURE_WINDOW]);
 }

 /**
  * Build the cache key of an IP's failure count.
  *
  * The IP is hashed, so the key only holds characters
  * that every OpenCart cache engine accepts.
  *
  * @param string $clientIp Client IP address.
  * @return string Cache key.
  */
 private function rateLimitKey(string $clientIp): string
 {
  return 'mobipaid.ratelimit.' . hash('sha256', $clientIp);
 }

 /**
  * Answer the webhook with a status and a fixed plain text body.
  *
  * The body is the reason phrase, so no order data
  * is ever echoed back.
  *
  * @param int $status HTTP status code.
  * @return void
  */
 private function respond(int $status)
 {
  $text = self::STATUS_TEXT[$status];

  $this->response->addHeader('HTTP/1.1 ' . $status . ' ' . $text);
  $this->response->addHeader('Content-Type: text/plain; charset=utf-8');
  $this->response->setOutput($text);
 }
}
