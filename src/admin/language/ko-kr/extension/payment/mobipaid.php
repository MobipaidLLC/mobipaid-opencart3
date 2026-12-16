<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = '확장 프로그램을 설치한 후 설정을 열고 Mobipaid Merchant Portal의 액세스 키를 입력하세요. POS 링크가 고객 입력 참조 번호 유형을 사용하고 판매 통화가 설정되어 있는지 확인하세요.';

// Text
$_['BACKEND_CH_PAYMENT'] = '결제';
$_['BACKEND_CH_SUCCESS'] = '성공: Mobipaid 설정을 수정했습니다.';
$_['BACKEND_CH_EDIT'] = 'Mobipaid 편집';

// Entry
$_['BACKEND_CH_TITLE'] = '제목';
$_['BACKEND_CH_DESCRIPTION'] = '설명';
$_['BACKEND_CH_ACCESS_KEY'] = '액세스 키';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Mobipaid Merchant Portal의 API 액세스 키입니다. mp_test_로 시작하는 키는 샌드박스를 사용합니다.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = '저장됨. 현재 키를 유지하려면 비워 두세요.';
$_['BACKEND_CH_PROCESSING_STATUS'] = '결제 완료 주문 상태';
$_['BACKEND_CH_FAILED_STATUS'] = '결제 실패 주문 상태';
$_['BACKEND_CH_REFUND_STATUS'] = '환불 주문 상태';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = '주문을 이 상태로 변경하면 Mobipaid 결제가 전액 환불됩니다.';
$_['BACKEND_CH_DEBUG'] = '디버그 로그';
$_['BACKEND_CH_DEBUG_HELP'] = '결제 정보를 OpenCart 로그 폴더의 mobipaid.log에 기록합니다. 키, 토큰, 개인 정보는 가려집니다.';
$_['BACKEND_CH_STATUS'] = '상태';
$_['BACKEND_CH_ZONE'] = '지역 구역';
$_['BACKEND_CH_ORDER'] = '정렬 순서';

// Error
$_['ERROR_PERMISSION'] = '경고: Mobipaid를 수정할 권한이 없습니다.';
$_['ERROR_MANDATORY'] = '은(는) 필수 항목입니다.';
$_['ERROR_ACCESS_KEY'] = '액세스 키가 유효한 Mobipaid 액세스 키가 아닙니다.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid에서 액세스 키를 거부했습니다: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Mobipaid에서 액세스 키를 확인할 수 없습니다. 나중에 다시 시도하거나 Mobipaid 지원팀에 문의하세요.';
$_['ERROR_POS_CURRENCY'] = 'Mobipaid POS 링크가 %s을(를) 허용하지 않습니다. Mobipaid 계정에서 POS 링크에 통화를 추가한 후 다시 저장하세요.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid에서 POS 링크에 %s을(를) 추가할 수 없습니다: %s';
$_['ERROR_ORDER_STATUS'] = '유효한 주문 상태를 선택하세요.';
$_['ERROR_FORM'] = '경고: 양식에 오류가 없는지 확인하세요.';
