<?php
// Logging configuration for EquityMirror

return [
    'log_level' => 'debug', // Set the log level (debug, info, notice, warning, error, critical, alert, emergency)
    'log_file' => __DIR__ . '/../storage/logs/app.log', // Path to the log file
    'log_format' => '[%datetime%] %level_name%: %message% %context%', // Log message format
    'date_format' => 'Y-m-d H:i:s', // Date format for log entries
];
