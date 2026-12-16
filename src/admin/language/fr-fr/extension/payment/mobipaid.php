<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Après avoir installé l\'extension, ouvrez ses paramètres et saisissez la clé d\'accès du portail marchand Mobipaid. Vérifiez que votre lien POS utilise le type de numéro de référence Saisie client et comprend les devises dans lesquelles vous vendez.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Paiement';
$_['BACKEND_CH_SUCCESS'] = 'Succès : vous avez modifié les paramètres Mobipaid.';
$_['BACKEND_CH_EDIT'] = 'Modifier Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Titre';
$_['BACKEND_CH_DESCRIPTION'] = 'Description';
$_['BACKEND_CH_ACCESS_KEY'] = 'Clé d\'accès';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Clé d\'accès à l\'API du portail marchand Mobipaid. Les clés commençant par mp_test_ utilisent le bac à sable.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Enregistrée. Laissez vide pour conserver la clé actuelle.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Statut de commande payée';
$_['BACKEND_CH_FAILED_STATUS'] = 'Statut de commande échouée';
$_['BACKEND_CH_REFUND_STATUS'] = 'Statut de commande remboursée';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Passer une commande à ce statut rembourse intégralement son paiement Mobipaid.';
$_['BACKEND_CH_DEBUG'] = 'Journal de débogage';
$_['BACKEND_CH_DEBUG_HELP'] = 'Écrit les détails de paiement dans mobipaid.log dans le dossier des journaux d\'OpenCart. Les clés, jetons et données personnelles sont masqués.';
$_['BACKEND_CH_STATUS'] = 'Statut';
$_['BACKEND_CH_ZONE'] = 'Zone géographique';
$_['BACKEND_CH_ORDER'] = 'Ordre de tri';

// Error
$_['ERROR_PERMISSION'] = 'Attention : vous n\'avez pas la permission de modifier Mobipaid.';
$_['ERROR_MANDATORY'] = 'est obligatoire.';
$_['ERROR_ACCESS_KEY'] = 'La clé d\'accès n\'est pas une clé d\'accès Mobipaid valide.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid a refusé la clé d\'accès : %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'La clé d\'accès n\'a pas pu être vérifiée auprès de Mobipaid. Réessayez plus tard ou contactez le support Mobipaid.';
$_['ERROR_POS_CURRENCY'] = 'Votre lien POS Mobipaid n\'accepte pas %s. Ajoutez la devise au lien POS dans votre compte Mobipaid, puis enregistrez à nouveau.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid n\'a pas pu ajouter %s à votre lien POS : %s';
$_['ERROR_ORDER_STATUS'] = 'Veuillez sélectionner un statut de commande valide.';
$_['ERROR_FORM'] = 'Attention : veuillez vérifier attentivement le formulaire.';
