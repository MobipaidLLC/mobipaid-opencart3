<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Depois de instalar a extensão, abra as suas definições e introduza a chave de acesso do Portal de Comerciantes Mobipaid. Certifique-se de que o seu link POS usa o tipo de número de referência Introdução pelo cliente e tem as moedas em que vende.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Pagamento';
$_['BACKEND_CH_SUCCESS'] = 'Sucesso: alterou as definições do Mobipaid.';
$_['BACKEND_CH_EDIT'] = 'Editar Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Título';
$_['BACKEND_CH_DESCRIPTION'] = 'Descrição';
$_['BACKEND_CH_ACCESS_KEY'] = 'Chave de acesso';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Chave de acesso à API do Portal de Comerciantes Mobipaid. As chaves que começam por mp_test_ usam o ambiente de testes.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Guardada. Deixe em branco para manter a chave atual.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Estado da encomenda paga';
$_['BACKEND_CH_FAILED_STATUS'] = 'Estado da encomenda falhada';
$_['BACKEND_CH_REFUND_STATUS'] = 'Estado da encomenda reembolsada';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Passar uma encomenda para este estado reembolsa na totalidade o seu pagamento Mobipaid.';
$_['BACKEND_CH_DEBUG'] = 'Registo de depuração';
$_['BACKEND_CH_DEBUG_HELP'] = 'Escreve os detalhes do pagamento em mobipaid.log na pasta de registos do OpenCart. Chaves, tokens e dados pessoais são ocultados.';
$_['BACKEND_CH_STATUS'] = 'Estado';
$_['BACKEND_CH_ZONE'] = 'Zona geográfica';
$_['BACKEND_CH_ORDER'] = 'Ordem de ordenação';

// Error
$_['ERROR_PERMISSION'] = 'Aviso: não tem permissão para alterar o Mobipaid.';
$_['ERROR_MANDATORY'] = 'é obrigatório.';
$_['ERROR_ACCESS_KEY'] = 'A chave de acesso não é uma chave de acesso Mobipaid válida.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'A Mobipaid rejeitou a chave de acesso: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Não foi possível verificar a chave de acesso na Mobipaid. Tente novamente mais tarde ou contacte o suporte da Mobipaid.';
$_['ERROR_POS_CURRENCY'] = 'O seu link POS da Mobipaid não aceita %s. Adicione a moeda ao link POS na sua conta Mobipaid e guarde novamente.';
$_['ERROR_POS_UPDATE'] = 'A Mobipaid não conseguiu adicionar %s ao seu link POS: %s';
$_['ERROR_ORDER_STATUS'] = 'Selecione um estado de encomenda válido.';
$_['ERROR_FORM'] = 'Aviso: verifique cuidadosamente o formulário quanto a erros.';
