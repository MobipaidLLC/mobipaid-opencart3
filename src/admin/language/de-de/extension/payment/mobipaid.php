<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Öffnen Sie nach der Installation die Einstellungen der Erweiterung und geben Sie den Zugriffsschlüssel aus dem Mobipaid Merchant Portal ein. Stellen Sie sicher, dass Ihr POS-Link den Referenznummerntyp Kundeneingabe verwendet und Ihre Verkaufswährungen enthält.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Zahlung';
$_['BACKEND_CH_SUCCESS'] = 'Erfolg: Sie haben die Mobipaid-Einstellungen geändert.';
$_['BACKEND_CH_EDIT'] = 'Mobipaid bearbeiten';

// Entry
$_['BACKEND_CH_TITLE'] = 'Titel';
$_['BACKEND_CH_DESCRIPTION'] = 'Beschreibung';
$_['BACKEND_CH_ACCESS_KEY'] = 'Zugriffsschlüssel';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'API-Zugriffsschlüssel aus dem Mobipaid Merchant Portal. Schlüssel, die mit mp_test_ beginnen, verwenden die Sandbox.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Gespeichert. Leer lassen, um den aktuellen Schlüssel zu behalten.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Bestellstatus bei Zahlung';
$_['BACKEND_CH_FAILED_STATUS'] = 'Bestellstatus bei Fehlschlag';
$_['BACKEND_CH_REFUND_STATUS'] = 'Bestellstatus für Erstattung';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Wird eine Bestellung auf diesen Status gesetzt, wird ihre Mobipaid-Zahlung vollständig erstattet.';
$_['BACKEND_CH_DEBUG'] = 'Debug-Protokoll';
$_['BACKEND_CH_DEBUG_HELP'] = 'Zahlungsdetails in mobipaid.log im OpenCart-Protokollordner schreiben. Schlüssel, Token und personenbezogene Daten werden geschwärzt.';
$_['BACKEND_CH_STATUS'] = 'Status';
$_['BACKEND_CH_ZONE'] = 'Geozone';
$_['BACKEND_CH_ORDER'] = 'Sortierreihenfolge';

// Error
$_['ERROR_PERMISSION'] = 'Warnung: Sie haben keine Berechtigung, Mobipaid zu ändern.';
$_['ERROR_MANDATORY'] = 'ist erforderlich.';
$_['ERROR_ACCESS_KEY'] = 'Der Zugriffsschlüssel ist kein gültiger Mobipaid-Zugriffsschlüssel.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid hat den Zugriffsschlüssel abgelehnt: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Der Zugriffsschlüssel konnte bei Mobipaid nicht geprüft werden. Bitte versuchen Sie es später erneut oder wenden Sie sich an den Mobipaid-Support.';
$_['ERROR_POS_CURRENCY'] = 'Ihr Mobipaid-POS-Link akzeptiert %s nicht. Fügen Sie die Währung dem POS-Link in Ihrem Mobipaid-Konto hinzu und speichern Sie erneut.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid konnte %s nicht zu Ihrem POS-Link hinzufügen: %s';
$_['ERROR_ORDER_STATUS'] = 'Bitte wählen Sie einen gültigen Bestellstatus.';
$_['ERROR_FORM'] = 'Warnung: Bitte prüfen Sie das Formular sorgfältig auf Fehler.';
