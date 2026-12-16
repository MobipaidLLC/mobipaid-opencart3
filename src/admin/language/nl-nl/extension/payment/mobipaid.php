<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Open na het installeren de instellingen van de extensie en voer de toegangssleutel uit het Mobipaid Merchant Portal in. Zorg dat je POS-link het referentienummertype Klantinvoer gebruikt en de valuta bevat waarin je verkoopt.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Betaling';
$_['BACKEND_CH_SUCCESS'] = 'Gelukt: je hebt de Mobipaid-instellingen gewijzigd.';
$_['BACKEND_CH_EDIT'] = 'Mobipaid bewerken';

// Entry
$_['BACKEND_CH_TITLE'] = 'Titel';
$_['BACKEND_CH_DESCRIPTION'] = 'Omschrijving';
$_['BACKEND_CH_ACCESS_KEY'] = 'Toegangssleutel';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'API-toegangssleutel uit het Mobipaid Merchant Portal. Sleutels die met mp_test_ beginnen gebruiken de sandbox.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Opgeslagen. Laat leeg om de huidige sleutel te behouden.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Orderstatus bij betaling';
$_['BACKEND_CH_FAILED_STATUS'] = 'Orderstatus bij mislukking';
$_['BACKEND_CH_REFUND_STATUS'] = 'Orderstatus bij terugbetaling';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Een order op deze status zetten betaalt de Mobipaid-betaling volledig terug.';
$_['BACKEND_CH_DEBUG'] = 'Foutopsporingslog';
$_['BACKEND_CH_DEBUG_HELP'] = 'Schrijft betaalgegevens naar mobipaid.log in de logmap van OpenCart. Sleutels, tokens en persoonsgegevens worden afgeschermd.';
$_['BACKEND_CH_STATUS'] = 'Status';
$_['BACKEND_CH_ZONE'] = 'Geozone';
$_['BACKEND_CH_ORDER'] = 'Sorteervolgorde';

// Error
$_['ERROR_PERMISSION'] = 'Waarschuwing: je hebt geen toestemming om Mobipaid te wijzigen.';
$_['ERROR_MANDATORY'] = 'is verplicht.';
$_['ERROR_ACCESS_KEY'] = 'De toegangssleutel is geen geldige Mobipaid-toegangssleutel.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid heeft de toegangssleutel geweigerd: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'De toegangssleutel kon niet worden gecontroleerd bij Mobipaid. Probeer het later opnieuw of neem contact op met Mobipaid-support.';
$_['ERROR_POS_CURRENCY'] = 'Uw Mobipaid POS-link accepteert %s niet. Voeg de valuta toe aan de POS-link in uw Mobipaid-account en sla opnieuw op.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid kon %s niet aan uw POS-link toevoegen: %s';
$_['ERROR_ORDER_STATUS'] = 'Selecteer een geldige orderstatus.';
$_['ERROR_FORM'] = 'Waarschuwing: controleer het formulier zorgvuldig op fouten.';
