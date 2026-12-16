<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Dopo aver installato l\'estensione, apri le sue impostazioni e inserisci la chiave di accesso del Portale Esercenti Mobipaid. Assicurati che il tuo link POS usi il tipo di numero di riferimento Inserimento cliente e includa le valute in cui vendi.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Pagamento';
$_['BACKEND_CH_SUCCESS'] = 'Operazione riuscita: hai modificato le impostazioni di Mobipaid.';
$_['BACKEND_CH_EDIT'] = 'Modifica Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Titolo';
$_['BACKEND_CH_DESCRIPTION'] = 'Descrizione';
$_['BACKEND_CH_ACCESS_KEY'] = 'Chiave di accesso';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Chiave di accesso API del Portale Esercenti Mobipaid. Le chiavi che iniziano con mp_test_ usano la sandbox.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Salvata. Lascia vuoto per mantenere la chiave attuale.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Stato ordine pagato';
$_['BACKEND_CH_FAILED_STATUS'] = 'Stato ordine non riuscito';
$_['BACKEND_CH_REFUND_STATUS'] = 'Stato ordine rimborsato';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Impostare un ordine su questo stato rimborsa interamente il suo pagamento Mobipaid.';
$_['BACKEND_CH_DEBUG'] = 'Log di debug';
$_['BACKEND_CH_DEBUG_HELP'] = 'Scrive i dettagli del pagamento in mobipaid.log nella cartella dei log di OpenCart. Chiavi, token e dati personali vengono oscurati.';
$_['BACKEND_CH_STATUS'] = 'Stato';
$_['BACKEND_CH_ZONE'] = 'Zona geografica';
$_['BACKEND_CH_ORDER'] = 'Ordinamento';

// Error
$_['ERROR_PERMISSION'] = 'Attenzione: non hai i permessi per modificare Mobipaid.';
$_['ERROR_MANDATORY'] = 'è obbligatorio.';
$_['ERROR_ACCESS_KEY'] = 'La chiave di accesso non è una chiave di accesso Mobipaid valida.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid ha rifiutato la chiave di accesso: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Impossibile verificare la chiave di accesso con Mobipaid. Riprova più tardi o contatta l\'assistenza Mobipaid.';
$_['ERROR_POS_CURRENCY'] = 'Il tuo link POS Mobipaid non accetta %s. Aggiungi la valuta al link POS nel tuo account Mobipaid, poi salva di nuovo.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid non ha potuto aggiungere %s al tuo link POS: %s';
$_['ERROR_ORDER_STATUS'] = 'Seleziona uno stato dell\'ordine valido.';
$_['ERROR_FORM'] = 'Attenzione: controlla attentamente il modulo per eventuali errori.';
