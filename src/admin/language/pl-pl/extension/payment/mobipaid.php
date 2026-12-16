<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Po zainstalowaniu rozszerzenia otwórz jego ustawienia i wpisz klucz dostępu z Mobipaid Merchant Portal. Upewnij się, że Twój link POS używa typu numeru referencyjnego Dane klienta i ma waluty, w których sprzedajesz.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Płatność';
$_['BACKEND_CH_SUCCESS'] = 'Sukces: zmieniono ustawienia Mobipaid.';
$_['BACKEND_CH_EDIT'] = 'Edytuj Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Tytuł';
$_['BACKEND_CH_DESCRIPTION'] = 'Opis';
$_['BACKEND_CH_ACCESS_KEY'] = 'Klucz dostępu';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Klucz dostępu do API z Mobipaid Merchant Portal. Klucze zaczynające się od mp_test_ używają piaskownicy.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Zapisano. Pozostaw puste, aby zachować obecny klucz.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Status zamówienia opłaconego';
$_['BACKEND_CH_FAILED_STATUS'] = 'Status zamówienia nieudanego';
$_['BACKEND_CH_REFUND_STATUS'] = 'Status zamówienia zwróconego';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Ustawienie zamówienia na ten status zwraca w całości jego płatność Mobipaid.';
$_['BACKEND_CH_DEBUG'] = 'Dziennik debugowania';
$_['BACKEND_CH_DEBUG_HELP'] = 'Zapisuje szczegóły płatności w mobipaid.log w folderze logów OpenCart. Klucze, tokeny i dane osobowe są ukrywane.';
$_['BACKEND_CH_STATUS'] = 'Status';
$_['BACKEND_CH_ZONE'] = 'Strefa geograficzna';
$_['BACKEND_CH_ORDER'] = 'Kolejność sortowania';

// Error
$_['ERROR_PERMISSION'] = 'Uwaga: nie masz uprawnień do modyfikowania Mobipaid.';
$_['ERROR_MANDATORY'] = 'jest wymagany.';
$_['ERROR_ACCESS_KEY'] = 'Klucz dostępu nie jest prawidłowym kluczem dostępu Mobipaid.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid odrzucił klucz dostępu: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Nie udało się sprawdzić klucza dostępu w Mobipaid. Spróbuj ponownie później lub skontaktuj się z pomocą Mobipaid.';
$_['ERROR_POS_CURRENCY'] = 'Twój link POS Mobipaid nie akceptuje %s. Dodaj walutę do linku POS na koncie Mobipaid, a następnie zapisz ponownie.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid nie mógł dodać %s do linku POS: %s';
$_['ERROR_ORDER_STATUS'] = 'Wybierz prawidłowy status zamówienia.';
$_['ERROR_FORM'] = 'Uwaga: dokładnie sprawdź formularz pod kątem błędów.';
