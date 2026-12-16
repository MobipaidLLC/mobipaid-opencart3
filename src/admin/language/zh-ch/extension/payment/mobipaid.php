<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = '安装扩展后，请打开其设置并输入 Mobipaid 商户门户中的访问密钥。请确认您的 POS 链接使用“客户输入”参考号类型，并已设置您销售所用的币种。';

// Text
$_['BACKEND_CH_PAYMENT'] = '支付';
$_['BACKEND_CH_SUCCESS'] = '成功：您已修改 Mobipaid 设置。';
$_['BACKEND_CH_EDIT'] = '编辑 Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = '标题';
$_['BACKEND_CH_DESCRIPTION'] = '描述';
$_['BACKEND_CH_ACCESS_KEY'] = '访问密钥';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Mobipaid 商户门户中的 API 访问密钥。以 mp_test_ 开头的密钥使用沙盒环境。';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = '已保存。留空以保留当前密钥。';
$_['BACKEND_CH_PROCESSING_STATUS'] = '已付款订单状态';
$_['BACKEND_CH_FAILED_STATUS'] = '付款失败订单状态';
$_['BACKEND_CH_REFUND_STATUS'] = '退款订单状态';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = '将订单改为此状态会全额退还其 Mobipaid 付款。';
$_['BACKEND_CH_DEBUG'] = '调试日志';
$_['BACKEND_CH_DEBUG_HELP'] = '将付款详情写入 OpenCart 日志文件夹中的 mobipaid.log。密钥、令牌和个人数据会被隐藏。';
$_['BACKEND_CH_STATUS'] = '状态';
$_['BACKEND_CH_ZONE'] = '地理区域';
$_['BACKEND_CH_ORDER'] = '排序';

// Error
$_['ERROR_PERMISSION'] = '警告：您没有修改 Mobipaid 的权限。';
$_['ERROR_MANDATORY'] = '为必填项。';
$_['ERROR_ACCESS_KEY'] = '访问密钥不是有效的 Mobipaid 访问密钥。';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid 拒绝了访问密钥：%s';
$_['ERROR_ACCESS_KEY_CHECK'] = '无法通过 Mobipaid 验证访问密钥。请稍后重试或联系 Mobipaid 支持。';
$_['ERROR_POS_CURRENCY'] = '您的 Mobipaid POS 链接不接受 %s。请在 Mobipaid 账户中将该货币添加到 POS 链接，然后重新保存。';
$_['ERROR_POS_UPDATE'] = 'Mobipaid 无法将 %s 添加到您的 POS 链接：%s';
$_['ERROR_ORDER_STATUS'] = '请选择有效的订单状态。';
$_['ERROR_FORM'] = '警告：请仔细检查表单中的错误。';
