<?php

return [
    'send_chunk_size' => (int) env('NOTIFICATION_SEND_CHUNK_SIZE', 1000),

    'queues' => [
        'default' => env('NOTIFICATION_QUEUE', 'notifications'),
        'otp' => env('NOTIFICATION_OTP_QUEUE', 'otp'),
    ],
];
