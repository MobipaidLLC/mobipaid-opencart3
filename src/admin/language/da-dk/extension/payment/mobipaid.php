<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Når udvidelsen er installeret, skal du åbne dens indstillinger og indtaste adgangsnøglen fra Mobipaid Merchant Portal. Sørg for, at dit POS-link bruger referencenummertypen Kundeinput og har de valutaer, du sælger i.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Betaling';
$_['BACKEND_CH_SUCCESS'] = 'Succes: Du har ændret Mobipaid-indstillingerne.';
$_['BACKEND_CH_EDIT'] = 'Rediger Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Titel';
$_['BACKEND_CH_DESCRIPTION'] = 'Beskrivelse';
$_['BACKEND_CH_ACCESS_KEY'] = 'Adgangsnøgle';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'API-adgangsnøgle fra Mobipaid Merchant Portal. Nøgler, der starter med mp_test_, bruger sandkassen.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Gemt. Lad feltet være tomt for at beholde den nuværende nøgle.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Ordrestatus ved betaling';
$_['BACKEND_CH_FAILED_STATUS'] = 'Ordrestatus ved fejl';
$_['BACKEND_CH_REFUND_STATUS'] = 'Ordrestatus ved refusion';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Når en ordre sættes til denne status, refunderes dens Mobipaid-betaling fuldt ud.';
$_['BACKEND_CH_DEBUG'] = 'Fejlfindingslog';
$_['BACKEND_CH_DEBUG_HELP'] = 'Skriv betalingsoplysninger til mobipaid.log i OpenCarts logmappe. Nøgler, tokens og persondata skjules.';
$_['BACKEND_CH_STATUS'] = 'Status';
$_['BACKEND_CH_ZONE'] = 'Geozone';
$_['BACKEND_CH_ORDER'] = 'Sorteringsrækkefølge';

// Error
$_['ERROR_PERMISSION'] = 'Advarsel: Du har ikke tilladelse til at ændre Mobipaid.';
$_['ERROR_MANDATORY'] = 'er påkrævet.';
$_['ERROR_ACCESS_KEY'] = 'Adgangsnøglen er ikke en gyldig Mobipaid-adgangsnøgle.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid afviste adgangsnøglen: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Adgangsnøglen kunne ikke kontrolleres hos Mobipaid. Prøv igen senere, eller kontakt Mobipaid-support.';
$_['ERROR_POS_CURRENCY'] = 'Dit Mobipaid POS-link accepterer ikke %s. Tilføj valutaen til POS-linket i din Mobipaid-konto, og gem igen.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid kunne ikke tilføje %s til dit POS-link: %s';
$_['ERROR_ORDER_STATUS'] = 'Vælg en gyldig ordrestatus.';
$_['ERROR_FORM'] = 'Advarsel: Kontroller formularen omhyggeligt for fejl.';
