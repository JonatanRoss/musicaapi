<?php

return [

    'secret' => env('JWT_SECRET') ?: env('APP_KEY'),

    'algoritmo' => 'HS256',

    'ttl' => (int) env('JWT_TTL', 60),

];
