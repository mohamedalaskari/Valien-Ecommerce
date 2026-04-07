<?php

return [
    'account_number' => env('ARAMEX_ACCOUNT_NUMBER'),
    'username'       => env('ARAMEX_USERNAME'),
    'password'       => env('ARAMEX_PASSWORD'),
    'pin'            => env('ARAMEX_PIN'), 
    'sandbox'        => env('ARAMEX_SANDBOX', true),
];
