<?php

/**
 * Copyright © Mobipaid.
 * Licensed under the GNU General Public License v3.0 or later; see LICENSE.
 */

require_once __DIR__ . '/../../mobipaid/mobipaid.php';

/**
 * Catalog controller OpenCart loads for the Mobipaid payment extension.
 *
 * Renders the confirm button on the checkout page and receives
 * the payment webhook at extension/payment/mobipaid/callback.
 *
 * @since 1.0.0
 */
class ControllerExtensionPaymentMobipaid extends ControllerMobipaid
{
 /**
  * Payment method code.
  *
  * @var string
  */
 protected $code = 'mobipaid';

 /**
  * Render the confirm button of the checkout page.
  *
  * The button posts to checkout/mobipaid, which creates
  * the payment link and redirects the customer.
  *
  * @return string Confirm button HTML.
  */
 public function index()
 {
  return $this->confirmHtml();
 }

 /**
  * Refund a Mobipaid payment when an admin moves the order to the refund status.
  *
  * Runs before api/order/history (event mobipaid_refund); on failure the status change
  * is stopped and the admin sees the error, otherwise OpenCart saves it as usual.
  *
  * @param string $route Route being called; required, so the method is not reachable by URL.
  * @param array $data Route arguments.
  * @return bool|null True when the request was answered here, null to let OpenCart continue.
  */
 public function refundOnHistory(&$route, &$data)
 {
  // Only signed-in API sessions (the admin order screen); OpenCart rejects the rest itself.
  if (!isset($this->session->data['api_id'])) {
   return null;
  }

  $this->load->model('checkout/order');
  $this->load->model('mobipaid/mobipaid');

  $order = $this->model_checkout_order->getOrder((int)($this->request->get['order_id'] ?? 0));
  $statusId = (int)($this->request->post['order_status_id'] ?? 0);

  if (!$order || $this->code !== ($order['payment_code'] ?? '')) {
   return null;
  }

  $result = $this->model_mobipaid_mobipaid->refundPayment($order, $statusId);
  if ($result['status']) {
   return null;
  }

  $this->load->language('extension/payment/mobipaid');
  $this->response->addHeader('Content-Type: application/json');
  $this->response->setOutput(json_encode(['error' => $this->language->get($result['errorMessage'])]));

  return true;
 }
}
