<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = '拡張機能をインストールしたら、設定を開いて Mobipaid Merchant Portal のアクセスキーを入力してください。POS リンクの参照番号タイプが「顧客入力」で、販売に使う通貨が設定されていることを確認してください。';

// Text
$_['BACKEND_CH_PAYMENT'] = '決済';
$_['BACKEND_CH_SUCCESS'] = '成功: Mobipaid の設定を変更しました。';
$_['BACKEND_CH_EDIT'] = 'Mobipaid を編集';

// Entry
$_['BACKEND_CH_TITLE'] = 'タイトル';
$_['BACKEND_CH_DESCRIPTION'] = '説明';
$_['BACKEND_CH_ACCESS_KEY'] = 'アクセスキー';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Mobipaid Merchant Portal の API アクセスキー。mp_test_ で始まるキーはサンドボックスを使用します。';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = '保存済みです。現在のキーを使い続ける場合は空欄のままにしてください。';
$_['BACKEND_CH_PROCESSING_STATUS'] = '支払い済み注文のステータス';
$_['BACKEND_CH_FAILED_STATUS'] = '失敗した注文のステータス';
$_['BACKEND_CH_REFUND_STATUS'] = '返金注文のステータス';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = '注文をこのステータスに変更すると、Mobipaid の支払いが全額返金されます。';
$_['BACKEND_CH_DEBUG'] = 'デバッグログ';
$_['BACKEND_CH_DEBUG_HELP'] = '支払いの詳細を OpenCart のログフォルダーの mobipaid.log に書き込みます。キー、トークン、個人データは伏せ字になります。';
$_['BACKEND_CH_STATUS'] = 'ステータス';
$_['BACKEND_CH_ZONE'] = '地域ゾーン';
$_['BACKEND_CH_ORDER'] = '並び順';

// Error
$_['ERROR_PERMISSION'] = '警告: Mobipaid を変更する権限がありません。';
$_['ERROR_MANDATORY'] = 'は必須です。';
$_['ERROR_ACCESS_KEY'] = 'アクセスキーが有効な Mobipaid アクセスキーではありません。';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid がアクセスキーを拒否しました: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Mobipaid でアクセスキーを確認できませんでした。しばらくしてから再試行するか、Mobipaid サポートにお問い合わせください。';
$_['ERROR_POS_CURRENCY'] = 'Mobipaid の POS リンクは %s を受け付けていません。Mobipaid アカウントで POS リンクに通貨を追加してから、もう一度保存してください。';
$_['ERROR_POS_UPDATE'] = 'Mobipaid は POS リンクに %s を追加できませんでした: %s';
$_['ERROR_ORDER_STATUS'] = '有効な注文ステータスを選択してください。';
$_['ERROR_FORM'] = '警告: フォームにエラーがないか確認してください。';
