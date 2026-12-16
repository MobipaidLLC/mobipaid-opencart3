<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'När tillägget är installerat öppnar du dess inställningar och anger åtkomstnyckeln från Mobipaid Merchant Portal. Kontrollera att din POS-länk använder referensnummertypen Kundinmatning och har de valutor du säljer i.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Betalning';
$_['BACKEND_CH_SUCCESS'] = 'Klart: Du har ändrat Mobipaid-inställningarna.';
$_['BACKEND_CH_EDIT'] = 'Redigera Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Titel';
$_['BACKEND_CH_DESCRIPTION'] = 'Beskrivning';
$_['BACKEND_CH_ACCESS_KEY'] = 'Åtkomstnyckel';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'API-åtkomstnyckel från Mobipaid Merchant Portal. Nycklar som börjar med mp_test_ använder sandlådan.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Sparad. Lämna tomt för att behålla den nuvarande nyckeln.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Orderstatus vid betalning';
$_['BACKEND_CH_FAILED_STATUS'] = 'Orderstatus vid misslyckande';
$_['BACKEND_CH_REFUND_STATUS'] = 'Orderstatus vid återbetalning';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'När en order sätts till denna status återbetalas dess Mobipaid-betalning helt.';
$_['BACKEND_CH_DEBUG'] = 'Felsökningslogg';
$_['BACKEND_CH_DEBUG_HELP'] = 'Skriver betalningsuppgifter till mobipaid.log i OpenCarts loggmapp. Nycklar, token och personuppgifter maskeras.';
$_['BACKEND_CH_STATUS'] = 'Status';
$_['BACKEND_CH_ZONE'] = 'Geozon';
$_['BACKEND_CH_ORDER'] = 'Sorteringsordning';

// Error
$_['ERROR_PERMISSION'] = 'Varning: Du har inte behörighet att ändra Mobipaid.';
$_['ERROR_MANDATORY'] = 'är obligatoriskt.';
$_['ERROR_ACCESS_KEY'] = 'Åtkomstnyckeln är inte en giltig Mobipaid-åtkomstnyckel.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid avvisade åtkomstnyckeln: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Åtkomstnyckeln kunde inte kontrolleras hos Mobipaid. Försök igen senare eller kontakta Mobipaids support.';
$_['ERROR_POS_CURRENCY'] = 'Din Mobipaid POS-länk accepterar inte %s. Lägg till valutan i POS-länken i ditt Mobipaid-konto och spara igen.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid kunde inte lägga till %s i din POS-länk: %s';
$_['ERROR_ORDER_STATUS'] = 'Välj en giltig orderstatus.';
$_['ERROR_FORM'] = 'Varning: Kontrollera formuläret noga efter fel.';
