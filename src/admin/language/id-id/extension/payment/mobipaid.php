<?php

// Heading
$_['heading_title'] = 'Mobipaid';
$_['text_mobipaid'] = '<a href="https://www.mobipaid.com" target="_blank" rel="noopener noreferrer"><img src="view/image/payment/mobipaid.png" alt="Mobipaid" title="Mobipaid" style="border: 1px solid #EEEEEE;" /></a>';
$_['text_success'] = 'Setelah ekstensi terpasang, buka pengaturannya dan masukkan kunci akses dari Mobipaid Merchant Portal. Pastikan POS link Anda memakai jenis nomor referensi Input Pelanggan dan memiliki mata uang yang Anda jual.';

// Text
$_['BACKEND_CH_PAYMENT'] = 'Pembayaran';
$_['BACKEND_CH_SUCCESS'] = 'Sukses: Anda telah mengubah pengaturan Mobipaid.';
$_['BACKEND_CH_EDIT'] = 'Ubah Mobipaid';

// Entry
$_['BACKEND_CH_TITLE'] = 'Judul';
$_['BACKEND_CH_DESCRIPTION'] = 'Deskripsi';
$_['BACKEND_CH_ACCESS_KEY'] = 'Kunci Akses';
$_['BACKEND_CH_ACCESS_KEY_HELP'] = 'Kunci akses API dari Mobipaid Merchant Portal. Kunci yang diawali mp_test_ memakai sandbox.';
$_['BACKEND_CH_ACCESS_KEY_SAVED'] = 'Tersimpan. Kosongkan untuk tetap memakai kunci saat ini.';
$_['BACKEND_CH_PROCESSING_STATUS'] = 'Status Pesanan Lunas';
$_['BACKEND_CH_FAILED_STATUS'] = 'Status Pesanan Gagal';
$_['BACKEND_CH_REFUND_STATUS'] = 'Status Pesanan Refund';
$_['BACKEND_CH_REFUND_STATUS_HELP'] = 'Mengubah pesanan ke status ini akan me-refund pembayaran Mobipaid-nya secara penuh.';
$_['BACKEND_CH_DEBUG'] = 'Log Debug';
$_['BACKEND_CH_DEBUG_HELP'] = 'Tulis detail pembayaran ke mobipaid.log di folder log OpenCart. Kunci, token, dan data pribadi disamarkan.';
$_['BACKEND_CH_STATUS'] = 'Status';
$_['BACKEND_CH_ZONE'] = 'Zona Geo';
$_['BACKEND_CH_ORDER'] = 'Urutan';

// Error
$_['ERROR_PERMISSION'] = 'Peringatan: Anda tidak memiliki izin untuk mengubah Mobipaid.';
$_['ERROR_MANDATORY'] = 'wajib diisi.';
$_['ERROR_ACCESS_KEY'] = 'Kunci akses bukan kunci akses Mobipaid yang valid.';
$_['ERROR_ACCESS_KEY_REJECTED'] = 'Mobipaid menolak kunci akses: %s';
$_['ERROR_ACCESS_KEY_CHECK'] = 'Kunci akses tidak dapat diperiksa ke Mobipaid. Coba lagi nanti atau hubungi dukungan Mobipaid.';
$_['ERROR_POS_CURRENCY'] = 'POS link Mobipaid Anda tidak menerima %s. Tambahkan mata uang tersebut ke POS link di akun Mobipaid Anda, lalu simpan lagi.';
$_['ERROR_POS_UPDATE'] = 'Mobipaid tidak dapat menambahkan %s ke POS link Anda: %s';
$_['ERROR_ORDER_STATUS'] = 'Silakan pilih status pesanan yang valid.';
$_['ERROR_FORM'] = 'Peringatan: Periksa kembali formulir dengan teliti.';
