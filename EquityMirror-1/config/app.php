<?php

return [
    'app_name' => 'EquityMirror',
    'version' => '1.0.0',
    'base_url' => env('BASE_URL', 'http://localhost:8000'),
    'debug' => env('APP_DEBUG', true),
    'log_level' => env('LOG_LEVEL', 'debug'),
    'session_timeout' => env('SESSION_TIMEOUT', 30), // in minutes
    'roles' => [
        'master' => 'master',
        'follower' => 'follower',
    ],
    'authentication' => [
        'jwt_secret' => env('JWT_SECRET', 'your_jwt_secret'),
        'token_expiration' => env('TOKEN_EXPIRATION', 3600), // in seconds
    ],
    'risk_management' => [
        'max_exposure' => env('MAX_EXPOSURE', 10000), // maximum exposure limit
        'daily_loss_limit' => env('DAILY_LOSS_LIMIT', 500), // daily loss limit
    ],
];