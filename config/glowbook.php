<?php

return [
    'users_url' => env('USERS_API_URL', 'http://127.0.0.1:8001/api'),

    'demo' => env('BOOKINGS_DEMO', false),

    'payments_url' => env('PAYMENTS_SERVICE_URL', 'http://127.0.0.1:8003'),
];