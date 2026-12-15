<?php

/**
 * Copyright © Mobipaid.
 * Licensed under the GNU General Public License v3.0 or later; see LICENSE.
 */

require_once __DIR__ . '/../../mobipaid/mobipaid.php';

/**
 * Catalog model OpenCart loads for the Mobipaid payment extension.
 *
 * Sets the method code, title and logo; everything else
 * is shared through ModelMobipaidMobipaid.
 *
 * @since 1.0.0
 */
class ModelExtensionPaymentMobipaid extends ModelMobipaidMobipaid
{
 /**
  * Payment method code.
  *
  * @var string
  */
 protected $code = 'mobipaid';

 /**
  * Language key of the default payment method title.
  *
  * @var string
  */
 protected $title = 'FRONTEND_PM_MOBIPAID';

 /**
  * Logo file name in image/mobipaid of the theme.
  *
  * @var string
  */
 protected $logo = 'mobipaid.png';
}
