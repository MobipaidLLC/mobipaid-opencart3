<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'После установки расширения откройте его настройки и введите ключ доступа из Mobipaid Merchant Portal. Убедитесь, что ваша POS-ссылка использует тип номера ссылки «Ввод клиентом» и содержит валюты, в которых вы продаёте.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Оплата';
$_['BACKEND_CH_SUCCESS'] = 'Успех: вы изменили настройки Mobipaid.';
$_['BACKEND_CH_EDIT'] = 'Изменить Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Заголовок';
$_['BACKEND_CH_DESCRIPTION'] = 'Описание';
$_['BACKEND_CH_ACCESS_KEY'] = 'Ключ доступа';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Ключ доступа к API из Mobipaid Merchant Portal. Ключи, начинающиеся с mp_test_, используют песочницу.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Сохранён. Оставьте пустым, чтобы сохранить текущий ключ.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Статус оплаченного заказа';
$_['BACKEND_CH_FAILED_STATUS'] = 'Статус неудачного заказа';
$_['BACKEND_CH_REFUND_STATUS'] = 'Статус возврата заказа';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Перевод заказа в этот статус полностью возвращает его платёж Mobipaid.';
$_['BACKEND_CH_DEBUG'] = 'Журнал отладки';
$_['BACKEND_CH_DEBUG_HELP'] = 'Записывает данные платежей в mobipaid.log в папке журналов OpenCart. Ключи, токены и персональные данные скрываются.';
$_['BACKEND_CH_STATUS'] = 'Статус';
$_['BACKEND_CH_ZONE'] = 'Географическая зона';
$_['BACKEND_CH_ORDER'] = 'Порядок сортировки';

// Error
$_['ERROR_PERMISSION'] = 'Внимание: у вас нет прав на изменение Mobipaid.';
$_['ERROR_MANDATORY'] = 'обязателен.';
$_['ERROR_ACCESS_KEY'] = 'Ключ доступа не является действительным ключом доступа Mobipaid.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid отклонил ключ доступа: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Не удалось проверить ключ доступа в Mobipaid. Повторите попытку позже или обратитесь в поддержку Mobipaid.';
$_['ERROR_POS_CURRENCY'] = 'Ваша POS-ссылка Mobipaid не принимает %s. Добавьте валюту в POS-ссылку в аккаунте Mobipaid и сохраните снова.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid не удалось добавить %s в вашу POS-ссылку: %s';
$_['ERROR_ORDER_STATUS'] = 'Выберите действительный статус заказа.';
$_['ERROR_FORM'] = 'Внимание: внимательно проверьте форму на наличие ошибок.';
