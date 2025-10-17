<?php

return [
    // path relatif dari storage/app/public (pakai asset('storage/...'))
    'qris_image'    => env('QRIS_IMAGE', 'qris/merchant_qr.jpeg'),
    'qris_merchant' => env('QRIS_MERCHANT', 'MotorKu Rental'),
    'qris_note'     => env('QRIS_NOTE', 'Pastikan nominal sesuai & upload bukti setelah bayar.'),
];
