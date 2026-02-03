<?php
return [
    'mirror' => [
        'enabled' => true,
        'default_lot_multiplier' => 1,
        'max_daily_loss' => 1000,
        'trade_execution_timeout' => 30, // in seconds
        'logging' => [
            'enabled' => true,
            'log_file' => storage_path('logs/mirror.log'),
            'log_level' => 'info',
        ],
        'risk_management' => [
            'max_exposure' => 5000,
            'risk_parameters' => [
                'max_drawdown' => 20, // in percentage
                'max_positions' => 5,
            ],
        ],
    ],
];