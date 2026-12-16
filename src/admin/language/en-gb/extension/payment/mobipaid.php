<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'After installing the extension, open its settings and enter the access key from the Mobipaid Merchant Portal. Make sure your POS link uses the Customer Input reference number type and has the currencies you sell in.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Payment';
$_['BACKEND_CH_SUCCESS'] = 'Success: You have modified the Mobipaid settings.';
$_['BACKEND_CH_EDIT'] = 'Edit Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Title';
$_['BACKEND_CH_DESCRIPTION'] = 'Description';
$_['BACKEND_CH_ACCESS_KEY'] = 'Access Key';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'API access key from the Mobipaid Merchant Portal. Keys starting with mp_test_ use the sandbox.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Saved. Leave blank to keep the current key.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Paid Order Status';
$_['BACKEND_CH_FAILED_STATUS'] = 'Failed Order Status';
$_['BACKEND_CH_REFUND_STATUS'] = 'Refund Order Status';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Setting an order to this status refunds its Mobipaid payment in full.';
$_['BACKEND_CH_DEBUG'] = 'Debug Log';
$_['BACKEND_CH_DEBUG_HELP'] = 'Write payment details to mobipaid.log in the OpenCart logs folder. Keys, tokens and personal data are redacted.';
$_['BACKEND_CH_STATUS'] = 'Status';
$_['BACKEND_CH_ZONE'] = 'Geo Zone';
$_['BACKEND_CH_ORDER'] = 'Sort Order';

// Error
$_['ERROR_PERMISSION'] = 'Warning: You do not have permission to modify Mobipaid.';
$_['ERROR_MANDATORY'] = 'is required.';
$_['ERROR_ACCESS_KEY'] = 'The access key is not a valid Mobipaid access key.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid rejected the access key: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'The access key could not be checked with Mobipaid. Please try again later or contact Mobipaid support.';
$_['ERROR_POS_CURRENCY'] = 'Your Mobipaid POS link does not accept %s. Add the currency to the POS link in your Mobipaid account, then save again.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid could not add %s to your POS link: %s';
$_['ERROR_ORDER_STATUS'] = 'Please select a valid order status.';
$_['ERROR_FORM'] = 'Warning: Please check the form carefully for errors.';
