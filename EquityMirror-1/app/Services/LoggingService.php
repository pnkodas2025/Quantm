<?php

namespace App\Services;

use Psr\Log\LoggerInterface;

class LoggingService
{
    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function logInfo(string $message, array $context = [])
    {
        $this->logger->info($message, $context);
    }

    public function logWarning(string $message, array $context = [])
    {
        $this->logger->warning($message, $context);
    }

    public function logError(string $message, array $context = [])
    {
        $this->logger->error($message, $context);
    }

    public function logTradeAction(string $action, array $tradeDetails)
    {
        $this->logInfo("Trade action: $action", $tradeDetails);
    }

    public function logUserAction(string $action, array $userDetails)
    {
        $this->logInfo("User action: $action", $userDetails);
    }
}