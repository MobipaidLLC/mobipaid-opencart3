<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Kun laajennus on asennettu, avaa sen asetukset ja syötä Mobipaid Merchant Portalista saatu käyttöavain. Varmista, että POS-linkkisi käyttää viitenumerotyyppiä Asiakkaan syöte ja sisältää myyntivaluuttasi.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Maksu';
$_['BACKEND_CH_SUCCESS'] = 'Onnistui: Olet muokannut Mobipaid-asetuksia.';
$_['BACKEND_CH_EDIT'] = 'Muokkaa Mobipaidia';

// Entry
$_['BACKEND_CH_TITLE'] = 'Otsikko';
$_['BACKEND_CH_DESCRIPTION'] = 'Kuvaus';
$_['BACKEND_CH_ACCESS_KEY'] = 'Käyttöavain';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'API-käyttöavain Mobipaid Merchant Portalista. mp_test_-alkuiset avaimet käyttävät testiympäristöä.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Tallennettu. Jätä tyhjäksi säilyttääksesi nykyisen avaimen.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Maksetun tilauksen tila';
$_['BACKEND_CH_FAILED_STATUS'] = 'Epäonnistuneen tilauksen tila';
$_['BACKEND_CH_REFUND_STATUS'] = 'Hyvitetyn tilauksen tila';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Kun tilaus asetetaan tähän tilaan, sen Mobipaid-maksu hyvitetään kokonaan.';
$_['BACKEND_CH_DEBUG'] = 'Vianetsintäloki';
$_['BACKEND_CH_DEBUG_HELP'] = 'Kirjoita maksutiedot tiedostoon mobipaid.log OpenCartin lokikansioon. Avaimet, tunnisteet ja henkilötiedot peitetään.';
$_['BACKEND_CH_STATUS'] = 'Tila';
$_['BACKEND_CH_ZONE'] = 'Maantieteellinen alue';
$_['BACKEND_CH_ORDER'] = 'Lajittelujärjestys';

// Error
$_['ERROR_PERMISSION'] = 'Varoitus: Sinulla ei ole oikeutta muokata Mobipaidia.';
$_['ERROR_MANDATORY'] = 'on pakollinen.';
$_['ERROR_ACCESS_KEY'] = 'Käyttöavain ei ole kelvollinen Mobipaid-käyttöavain.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid hylkäsi käyttöavaimen: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Käyttöavainta ei voitu tarkistaa Mobipaidista. Yritä myöhemmin uudelleen tai ota yhteyttä Mobipaidin tukeen.';
$_['ERROR_POS_CURRENCY'] = 'Mobipaid-POS-linkkisi ei hyväksy valuuttaa %s. Lisää valuutta POS-linkkiin Mobipaid-tililläsi ja tallenna uudelleen.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid ei voinut lisätä valuuttaa %s POS-linkkiisi: %s';
$_['ERROR_ORDER_STATUS'] = 'Valitse kelvollinen tilauksen tila.';
$_['ERROR_FORM'] = 'Varoitus: Tarkista lomake huolellisesti virheiden varalta.';
