<?php

/**
 * Copyright © Mobipaid.
 * Licensed under the GNU General Public License v3.0 or later; see LICENSE.
 */

require_once __DIR__ . '/../mobipaid/mobipaid.php';

/**
 * Catalog controller at checkout/mobipaid.
 *
 * Its index() creates the Mobipaid payment link for the order
 * in the session and redirects the customer to it.
 *
 * @since 1.0.0
 */
class ControllerCheckoutMobipaid extends ControllerMobipaid
{
 /**
  * Payment method code.
  *
  * @var string
  */
 protected $code = 'mobipaid';
}
