<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'بعد تثبيت الإضافة، افتح إعداداتها وأدخل مفتاح الوصول من بوابة تجار Mobipaid. تأكد من أن رابط نقطة البيع يستخدم نوع الرقم المرجعي "إدخال العميل" ويتضمن العملات التي تبيع بها.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'الدفع';
$_['BACKEND_CH_SUCCESS'] = 'تم بنجاح: لقد قمت بتعديل إعدادات Mobipaid.';
$_['BACKEND_CH_EDIT'] = 'تعديل Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'العنوان';
$_['BACKEND_CH_DESCRIPTION'] = 'الوصف';
$_['BACKEND_CH_ACCESS_KEY'] = 'مفتاح الوصول';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'مفتاح الوصول إلى API من بوابة تجار Mobipaid. المفاتيح التي تبدأ بـ mp_test_ تستخدم بيئة الاختبار.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'محفوظ. اتركه فارغًا للإبقاء على المفتاح الحالي.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'حالة الطلب المدفوع';
$_['BACKEND_CH_FAILED_STATUS'] = 'حالة الطلب الفاشل';
$_['BACKEND_CH_REFUND_STATUS'] = 'حالة طلب الاسترداد';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'تغيير الطلب إلى هذه الحالة يسترد دفعة Mobipaid بالكامل.';
$_['BACKEND_CH_DEBUG'] = 'سجل التصحيح';
$_['BACKEND_CH_DEBUG_HELP'] = 'كتابة تفاصيل الدفع في mobipaid.log داخل مجلد سجلات OpenCart. يتم إخفاء المفاتيح والرموز والبيانات الشخصية.';
$_['BACKEND_CH_STATUS'] = 'الحالة';
$_['BACKEND_CH_ZONE'] = 'المنطقة الجغرافية';
$_['BACKEND_CH_ORDER'] = 'ترتيب الفرز';

// Error
$_['ERROR_PERMISSION'] = 'تحذير: ليس لديك صلاحية لتعديل Mobipaid.';
$_['ERROR_MANDATORY'] = 'مطلوب.';
$_['ERROR_ACCESS_KEY'] = 'مفتاح الوصول ليس مفتاح وصول Mobipaid صالحًا.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'رفضت Mobipaid مفتاح الوصول: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'تعذر التحقق من مفتاح الوصول لدى Mobipaid. يرجى المحاولة لاحقًا أو التواصل مع دعم Mobipaid.';
$_['ERROR_POS_CURRENCY'] = 'رابط نقطة البيع في Mobipaid لا يقبل %s. أضف العملة إلى رابط نقطة البيع في حساب Mobipaid ثم احفظ مرة أخرى.';
$_['ERROR_POS_UPDATE'] = 'تعذر على Mobipaid إضافة %s إلى رابط نقطة البيع: %s';
$_['ERROR_ORDER_STATUS'] = 'يرجى اختيار حالة طلب صالحة.';
$_['ERROR_FORM'] = 'تحذير: يرجى التحقق من النموذج بعناية بحثًا عن الأخطاء.';
