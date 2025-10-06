<?php

return [
    'paystack' => [
        'secret' => getenv('PAYSTACK_SECRET'),
    ],
    'stripe' => [
        'secret' => getenv('STRIPE_SECRET'),
    ],
    'twilio' => [
        'sid' => getenv('TWILIO_SID'),
        'token' => getenv('TWILIO_AUTH_TOKEN'),
        'from' => getenv('TWILIO_FROM'),
    ],
    'sendgrid' => [
        'key' => getenv('SENDGRID_API_KEY'),
    ],
];