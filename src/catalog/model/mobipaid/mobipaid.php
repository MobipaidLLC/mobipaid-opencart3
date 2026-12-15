<?php

/**
 * Copyright © Mobipaid.
 * Licensed under the GNU General Public License v3.0 or later; see LICENSE.
 */

require_once __DIR__ . '/../../controller/mobipaid/mobipaidapi.php';

/**
 * Shared catalog model of the Mobipaid payment method.
 *
 * Offers the method at checkout, stores payment attempts and results,
 * runs refunds and writes the redacted Mobipaid log.
 *
 * @since 1.0.0
 */
class ModelMobipaidMobipaid extends Model
{
 /**
  * Order status used for paid orders when none is configured (OpenCart "Processing").
  */
 public const DEFAULT_PROCESSING_STATUS_ID = 2;

 /**
  * Order status used for failed payments when none is configured (OpenCart "Failed").
  */
 public const DEFAULT_FAILED_STATUS_ID = 10;

 /**
  * Order status that triggers a refund when none is configured (OpenCart "Refunded").
  */
 public const DEFAULT_REFUND_STATUS_ID = 11;

 /**
  * Log file written in the OpenCart logs folder.
  */
 public const LOG_FILE = 'mobipaid.log';

 /**
  * Payment method code, set by the extension model.
  *
  * @var string
  */
 protected $code = '';

 /**
  * Language key of the default payment method title.
  *
  * @var string
  */
 protected $title = '';

 /**
  * Logo file name in image/mobipaid of the theme.
  *
  * @var string
  */
 protected $logo = '';

 /**
  * Offer the payment method at checkout.
  *
  * The method is shown when it is enabled for the address geo zone; the
  * configured title is used, with the translated name as fallback.
  *
  * @param array $address Payment address.
  * @param float $total Order total.
  * @return array Method data, or an empty array when not available.
  */
 public function getMethod($address, $total)
 {
  $this->load->language('extension/payment/mobipaid');

  $geoZoneId = (int)$this->config->get('payment_' . $this->code . '_geo_zone_id');
  $query = $this->db->query(
   "SELECT * FROM `" . DB_PREFIX . "zone_to_geo_zone` WHERE geo_zone_id = '" . $geoZoneId
    . "' AND country_id = '" . (int)($address['country_id'] ?? 0)
    . "' AND (zone_id = '" . (int)($address['zone_id'] ?? 0) . "' OR zone_id = '0')"
  );

  if ($geoZoneId && !$query->num_rows) {
   return [];
  }

  $title = trim((string)$this->config->get('payment_' . $this->code . '_title'));

  return [
   'code' => $this->code,
   'title' => '' !== $title ? $title : $this->language->get($this->title),
   'logo' => $this->getLogo(),
   'terms' => '',
   'sort_order' => (int)$this->config->get('payment_' . $this->code . '_sort_order'),
  ];
 }

 /**
  * Get the configured order status of a payment outcome.
  *
  * Falls back to the OpenCart default status of the same name
  * when the merchant has not chosen one yet.
  *
  * @param string $type processing, failed or refund.
  * @return int Order status ID.
  */
 public function getOrderStatusId(string $type): int
 {
  $defaults = [
   'processing' => self::DEFAULT_PROCESSING_STATUS_ID,
   'failed' => self::DEFAULT_FAILED_STATUS_ID,
   'refund' => self::DEFAULT_REFUND_STATUS_ID,
  ];
  $configured = (int)$this->config->get('payment_mobipaid_' . $type . '_status_id');

  return $configured > 0 ? $configured : $defaults[$type];
 }

 /**
  * Write an informational message when the debug log is enabled.
  *
  * Used for the normal payment flow; the message and context
  * are redacted before they are written.
  *
  * @param string $message Message text.
  * @param array $context Extra data, redacted before writing.
  * @return void
  */
 public function log($message, array $context = [])
 {
  if ($this->config->get('payment_mobipaid_debug')) {
   $this->writeLog('INFO', (string)$message, $context);
  }
 }

 /**
  * Write a warning, whether or not the debug log is enabled.
  *
  * Used for rejected webhooks and failed API calls, which
  * the merchant must be able to see after the fact.
  *
  * @param string $message Message text.
  * @param array $context Extra data, redacted before writing.
  * @return void
  */
 public function warning($message, array $context = [])
 {
  $this->writeLog('WARNING', (string)$message, $context);
 }

 /**
  * Get the stored payment attempt of an order.
  *
  * Holds the Mobipaid reference and the secret that signs
  * the webhook token of the latest attempt.
  *
  * @param int $orderId Order ID.
  * @return array|false Row with transaction_id and secret_key, or false.
  */
 public function getPaymentMobipaidData($orderId)
 {
  $query = $this->db->query(
   "SELECT * FROM `" . DB_PREFIX . "payment_mobipaid_data` WHERE order_id = '" . (int)$orderId
    . "' ORDER BY id DESC LIMIT 1"
  );

  return $query->num_rows ? $query->row : false;
 }

 /**
  * Store a new payment attempt of an order.
  *
  * The reference and secret replace those of an earlier attempt,
  * so only the latest payment link can update the order.
  *
  * @param int $orderId Order ID.
  * @param string $transactionId Mobipaid reference.
  * @param string $secretKey Per-order webhook secret.
  * @return void
  */
 public function saveTransaction($orderId, $transactionId, $secretKey)
 {
  $orderId = (int)$orderId;
  $transactionId = $this->db->escape((string)$transactionId);
  $secretKey = $this->db->escape((string)$secretKey);

  if ($this->getPaymentMobipaidData($orderId)) {
   $this->db->query(
    "UPDATE `" . DB_PREFIX . "payment_mobipaid_data` SET transaction_id = '" . $transactionId
     . "', secret_key = '" . $secretKey . "' WHERE order_id = '" . $orderId . "'"
   );
   return;
  }

  $this->db->query(
   "INSERT INTO `" . DB_PREFIX . "payment_mobipaid_data` SET order_id = '" . $orderId
    . "', transaction_id = '" . $transactionId . "', secret_key = '" . $secretKey . "'"
  );
 }

 /**
  * Get the latest payment result of an order.
  *
  * Used to ignore repeated webhooks for a paid order
  * and to find the payment to refund.
  *
  * @param int $orderId Order ID.
  * @return array|false Payment result row, or false.
  */
 public function getMobipaidOrder($orderId)
 {
  $query = $this->db->query(
   "SELECT * FROM `" . DB_PREFIX . "payment_mobipaid_orders` WHERE order_id = '" . (int)$orderId
    . "' ORDER BY id DESC LIMIT 1"
  );

  return $query->num_rows ? $query->row : false;
 }

 /**
  * Save a payment result.
  *
  * Every value is cast or escaped, because the payment ID, amount
  * and currency come from the webhook body.
  *
  * @param array $data order_id, payment_id, amount, currency and result.
  * @return void
  */
 public function saveOrder($data)
 {
  $this->db->query(
   "INSERT INTO `" . DB_PREFIX . "payment_mobipaid_orders` SET order_id = '" . (int)$data['order_id']
    . "', payment_id = '" . $this->db->escape((string)$data['payment_id'])
    . "', amount = '" . (float)$data['amount']
    . "', currency = '" . $this->db->escape(substr((string)$data['currency'], 0, 3))
    . "', result = '" . $this->db->escape(substr((string)$data['result'], 0, 8)) . "'"
  );
 }

 /**
  * Refund the Mobipaid payment of an order when it moves to the refund status.
  *
  * Called from the order history API (see README); every other status
  * change passes through untouched, and a payment is refunded only once.
  *
  * @param array $orderInfo Order from checkout/order getOrder().
  * @param int $orderStatusId New order status ID.
  * @return array status, order_status_id and successMessage or errorMessage.
  */
 public function refundPayment($orderInfo, $orderStatusId)
 {
  $result = ['status' => true, 'order_status_id' => (int)$orderStatusId, 'successMessage' => 'text_success'];

  if ((int)$orderStatusId !== $this->getOrderStatusId('refund')) {
   return $result;
  }

  $payment = $this->getMobipaidOrder($orderInfo['order_id'] ?? 0);

  if ($payment && 'refunded' === $payment['result']) {
   $result['successMessage'] = 'SUCCESS_MOBIPAID_REFUND_PAYMENT';
   return $result;
  }

  if (!$payment || 'success' !== $payment['result'] || !MobipaidSecurity::isValidPaymentId($payment['payment_id'])) {
   return $this->refundError($orderStatusId, 'ERROR_MOBIPAID_REFUND_PAYMENT');
  }

  MobipaidApi::configure($this->config->get('payment_mobipaid_access_key'));
  $response = MobipaidApi::doRefund($payment['payment_id'], [
   'email' => (string)($orderInfo['email'] ?? ''),
   'amount' => (float)$payment['amount'],
  ]);
  $this->log('Mobipaid refund response for order #' . (int)$payment['order_id'], $response);

  if ('refund' !== ($response['body']['status'] ?? '')) {
   $this->warning('Mobipaid refund failed for order #' . (int)$payment['order_id'], $response);
   return $this->refundError($orderStatusId, 'FAILED_MOBIPAID_REFUND_PAYMENT');
  }

  $this->db->query(
   "UPDATE `" . DB_PREFIX . "payment_mobipaid_orders` SET result = 'refunded' WHERE id = '" . (int)$payment['id'] . "'"
  );
  $result['successMessage'] = 'SUCCESS_MOBIPAID_REFUND_PAYMENT';

  return $result;
 }

 /**
  * Build the result of a refund that did not happen.
  *
  * The order history API shows the message and keeps
  * the order in its current status.
  *
  * @param int $orderStatusId Requested order status ID.
  * @param string $message Language key of the error.
  * @return array status false, order_status_id and errorMessage.
  */
 protected function refundError($orderStatusId, string $message): array
 {
  return ['status' => false, 'order_status_id' => (int)$orderStatusId, 'errorMessage' => $message];
 }

 /**
  * Build the logo shown next to the payment method.
  *
  * The logo of the active theme is used when it has one,
  * otherwise the one shipped with the default theme.
  *
  * @return string Image HTML.
  */
 protected function getLogo()
 {
  $theme = basename((string)$this->config->get('config_template'));
  $path = 'catalog/view/theme/' . $theme . '/image/mobipaid/' . $this->logo;

  if ('' === $theme || !is_file(DIR_APPLICATION . 'view/theme/' . $theme . '/image/mobipaid/' . $this->logo)) {
   $path = 'catalog/view/theme/default/image/mobipaid/' . $this->logo;
  }

  return '<img src="' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '" alt="Mobipaid" style="height:35px;" />';
 }

 /**
  * Append one redacted line to the Mobipaid log.
  *
  * Card numbers, keys, tokens and personal data are masked
  * before anything reaches the disk.
  *
  * @param string $level Log level.
  * @param string $message Message text.
  * @param array $context Extra data.
  * @return void
  */
 private function writeLog(string $level, string $message, array $context)
 {
  $line = date('Y-m-d H:i:s') . ' ' . $level . ' ' . MobipaidSecurity::redact($message);

  if ([] !== $context) {
   $line .= ' ' . json_encode(MobipaidSecurity::redact($context), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  }

  file_put_contents(DIR_LOGS . self::LOG_FILE, $line . "\n", FILE_APPEND | LOCK_EX);
 }
}
