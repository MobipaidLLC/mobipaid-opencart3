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
}
