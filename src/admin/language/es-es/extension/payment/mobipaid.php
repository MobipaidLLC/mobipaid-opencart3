<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Después de instalar la extensión, abra su configuración e introduzca la clave de acceso del Portal de Comerciantes de Mobipaid. Asegúrese de que su enlace POS use el tipo de número de referencia Entrada del cliente y tenga las monedas en las que vende.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Pago';
$_['BACKEND_CH_SUCCESS'] = 'Éxito: ha modificado la configuración de Mobipaid.';
$_['BACKEND_CH_EDIT'] = 'Editar Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Título';
$_['BACKEND_CH_DESCRIPTION'] = 'Descripción';
$_['BACKEND_CH_ACCESS_KEY'] = 'Clave de acceso';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Clave de acceso a la API del Portal de Comerciantes de Mobipaid. Las claves que empiezan por mp_test_ usan el entorno de pruebas.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Guardada. Déjela en blanco para mantener la clave actual.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Estado del pedido pagado';
$_['BACKEND_CH_FAILED_STATUS'] = 'Estado del pedido fallido';
$_['BACKEND_CH_REFUND_STATUS'] = 'Estado del pedido reembolsado';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Al cambiar un pedido a este estado se reembolsa por completo su pago de Mobipaid.';
$_['BACKEND_CH_DEBUG'] = 'Registro de depuración';
$_['BACKEND_CH_DEBUG_HELP'] = 'Escribe los detalles del pago en mobipaid.log en la carpeta de registros de OpenCart. Las claves, los tokens y los datos personales se ocultan.';
$_['BACKEND_CH_STATUS'] = 'Estado';
$_['BACKEND_CH_ZONE'] = 'Zona geográfica';
$_['BACKEND_CH_ORDER'] = 'Orden';

// Error
$_['ERROR_PERMISSION'] = 'Advertencia: no tiene permiso para modificar Mobipaid.';
$_['ERROR_MANDATORY'] = 'es obligatorio.';
$_['ERROR_ACCESS_KEY'] = 'La clave de acceso no es una clave de acceso de Mobipaid válida.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid rechazó la clave de acceso: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'No se pudo comprobar la clave de acceso con Mobipaid. Inténtelo de nuevo más tarde o contacte con el soporte de Mobipaid.';
$_['ERROR_POS_CURRENCY'] = 'Su enlace POS de Mobipaid no acepta %s. Añada la moneda al enlace POS en su cuenta de Mobipaid y vuelva a guardar.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid no pudo añadir %s a su enlace POS: %s';
$_['ERROR_ORDER_STATUS'] = 'Seleccione un estado de pedido válido.';
$_['ERROR_FORM'] = 'Advertencia: revise el formulario cuidadosamente en busca de errores.';
