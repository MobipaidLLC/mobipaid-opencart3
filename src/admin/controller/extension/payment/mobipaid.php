<?php

/**
 * Copyright © Mobipaid.
 * Licensed under the GNU General Public License v3.0 or later; see LICENSE.
 */

require_once DIR_CATALOG . 'controller/mobipaid/mobipaidapi.php';

/**
 * Admin settings page of the Mobipaid payment extension.
 *
 * Saves only the known settings after a permission check and validation;
 * the saved access key is never sent back to the browser.
 *
 * @since 1.0.0
 */
class ControllerExtensionPaymentMobipaid extends Controller
{
 /**
  * Settings saved by the form, without the payment_mobipaid_ prefix.
  */
 private const FIELDS = [
  'title',
  'description',
  'access_key',
  'processing_status_id',
  'failed_status_id',
  'refund_status_id',
  'debug',
  'geo_zone_id',
  'status',
  'sort_order',
 ];

 /**
  * Validation errors of the submitted form, keyed by field.
  *
  * @var array
  */
 private $error = [];

 /**
  * Show and save the settings form.
  *
  * A valid POST saves the settings and returns to the payment list;
  * otherwise the form is shown with the submitted or saved values.
  *
  * @return void
  */
 public function index()
 {
  $this->load->language('extension/payment/mobipaid');
  $this->document->setTitle($this->language->get('heading_title'));
  $this->load->model('setting/setting');
  $this->load->model('extension/payment/mobipaid');
  $this->load->model('localisation/order_status');
  $this->load->model('localisation/geo_zone');

  $orderStatuses = $this->model_localisation_order_status->getOrderStatuses();
  $geoZones = $this->model_localisation_geo_zone->getGeoZones();
  $isPost = 'POST' === ($this->request->server['REQUEST_METHOD'] ?? '');

  if ($isPost && $this->validate($orderStatuses, $geoZones)) {
   $this->model_extension_payment_mobipaid->upgrade();
   $this->model_setting_setting->editSetting('payment_mobipaid', $this->settingsFromPost());
   $this->session->data['success'] = $this->language->get('BACKEND_CH_SUCCESS');
   $this->response->redirect($this->link('marketplace/extension', '&type=payment'));
   return;
  }

  $paymentsUrl = $this->link('marketplace/extension', '&type=payment');
  $data = [
   'error_warning' => $this->error['warning'] ?? '',
   'error_access_key' => $this->error['access_key'] ?? '',
   'error_order_status' => $this->error['order_status'] ?? '',
   'breadcrumbs' => [
    ['text' => $this->language->get('text_home'), 'href' => $this->link('common/dashboard')],
    ['text' => $this->language->get('BACKEND_CH_PAYMENT'), 'href' => $paymentsUrl],
    ['text' => $this->language->get('heading_title'), 'href' => $this->link('extension/payment/mobipaid')],
   ],
   'action' => $this->link('extension/payment/mobipaid'),
   'cancel' => $paymentsUrl,
   'access_key_saved' => '' !== (string)$this->config->get('payment_mobipaid_access_key'),
   'order_statuses' => $orderStatuses,
   'geo_zones' => $geoZones,
   'version' => MobipaidApi::VERSION,
  ];

  foreach ($this->formValues() as $key => $value) {
   $data['payment_mobipaid_' . $key] = $value;
  }

  $data['header'] = $this->load->controller('common/header');
  $data['column_left'] = $this->load->controller('common/column_left');
  $data['footer'] = $this->load->controller('common/footer');

  $this->response->setOutput($this->load->view('extension/payment/mobipaid', $data));
 }

 /**
  * Create the Mobipaid tables when the extension is installed.
  *
  * Called by OpenCart from Extensions > Payments; the loaded language makes
  * the install message explain the next setup step.
  *
  * @return void
  */
 public function install()
 {
  $this->load->language('extension/payment/mobipaid');
  $this->load->model('extension/payment/mobipaid');
  $this->model_extension_payment_mobipaid->install();
 }

 /**
  * Validate the submitted settings.
  *
  * Checks the modify permission, the access key format, the order
  * statuses, the geo zone and the sort order.
  *
  * @param array $orderStatuses Order statuses of the store.
  * @param array $geoZones Geo zones of the store.
  * @return bool True when the settings may be saved.
  */
 private function validate(array $orderStatuses, array $geoZones): bool
 {
  if (!$this->user->hasPermission('modify', 'extension/payment/mobipaid')) {
   $this->error['warning'] = $this->language->get('ERROR_PERMISSION');
   return false;
  }

  $post = $this->request->post;
  $accessKey = trim((string)($post['payment_mobipaid_access_key'] ?? ''));
  $hasSavedKey = '' !== (string)$this->config->get('payment_mobipaid_access_key');

  if ('' === $accessKey && !$hasSavedKey) {
   $this->error['access_key'] = $this->language->get('BACKEND_CH_ACCESS_KEY') . ' '
    . $this->language->get('ERROR_MANDATORY');
  } elseif ('' !== $accessKey && !MobipaidSecurity::isValidAccessKey($accessKey)) {
   $this->error['access_key'] = $this->language->get('ERROR_ACCESS_KEY');
  }

  $statusIds = array_map('intval', array_column($orderStatuses, 'order_status_id'));
  foreach (['processing', 'failed', 'refund'] as $type) {
   if (!in_array((int)($post['payment_mobipaid_' . $type . '_status_id'] ?? 0), $statusIds, true)) {
    $this->error['order_status'] = $this->language->get('ERROR_ORDER_STATUS');
   }
  }

  $geoZoneIds = array_map('intval', array_column($geoZones, 'geo_zone_id'));
  $geoZoneId = (int)($post['payment_mobipaid_geo_zone_id'] ?? 0);
  $sortOrder = trim((string)($post['payment_mobipaid_sort_order'] ?? ''));
  if ((0 !== $geoZoneId && !in_array($geoZoneId, $geoZoneIds, true)) || !preg_match('/^\d{0,5}$/D', $sortOrder)) {
   $this->error['warning'] = $this->language->get('ERROR_FORM');
  }

  if ($this->error && !isset($this->error['warning'])) {
   $this->error['warning'] = $this->language->get('ERROR_FORM');
  }

  return !$this->error;
 }

 /**
  * Build the settings to save from the submitted form.
  *
  * Only known fields are taken, numbers are cast, and an empty
  * access key keeps the key that is already saved.
  *
  * @return array Settings keyed by their full name.
  */
 private function settingsFromPost(): array
 {
  $settings = [];
  foreach (self::FIELDS as $field) {
   $settings['payment_mobipaid_' . $field] = trim((string)($this->request->post['payment_mobipaid_' . $field] ?? ''));
  }

  if ('' === $settings['payment_mobipaid_access_key']) {
   $settings['payment_mobipaid_access_key'] = (string)$this->config->get('payment_mobipaid_access_key');
  }

  foreach (['processing_status_id', 'failed_status_id', 'refund_status_id', 'geo_zone_id'] as $field) {
   $settings['payment_mobipaid_' . $field] = (int)$settings['payment_mobipaid_' . $field];
  }
  $settings['payment_mobipaid_debug'] = $settings['payment_mobipaid_debug'] ? 1 : 0;
  $settings['payment_mobipaid_status'] = $settings['payment_mobipaid_status'] ? 1 : 0;

  return $settings;
 }

 /**
  * Get the values shown in the form.
  *
  * Submitted values win over saved ones, and the OpenCart default
  * statuses are preselected; the access key is never included.
  *
  * @return array Form values keyed by field.
  */
 private function formValues(): array
 {
  $defaults = [
   'processing_status_id' => ModelExtensionPaymentMobipaid::DEFAULT_PROCESSING_STATUS_ID,
   'failed_status_id' => ModelExtensionPaymentMobipaid::DEFAULT_FAILED_STATUS_ID,
   'refund_status_id' => ModelExtensionPaymentMobipaid::DEFAULT_REFUND_STATUS_ID,
  ];
  $values = [];

  foreach (array_diff(self::FIELDS, ['access_key']) as $field) {
   $key = 'payment_mobipaid_' . $field;
   $saved = $this->config->get($key);
   $fallback = (null === $saved || '' === $saved) ? ($defaults[$field] ?? '') : $saved;
   $values[$field] = $this->request->post[$key] ?? $fallback;
  }

  return $values;
 }

 /**
  * Build an admin link that carries the user token.
  *
  * Every admin route needs the token of the session;
  * extra query arguments are appended after it.
  *
  * @param string $route Route.
  * @param string $args Extra query string, starting with &.
  * @return string Admin URL.
  */
 private function link(string $route, string $args = ''): string
 {
  return $this->url->link($route, 'user_token=' . ($this->session->data['user_token'] ?? '') . $args, true);
 }
}
