<?php

namespace App\Logging;

use Illuminate\Log\Logger;

class SensitiveDataTap
{
    /**
     * Customize the given logger instance.
     * Adds the SensitiveDataProcessor to redact sensitive data from all log messages.
     */
    public function __invoke(Logger $logger): void
    {
        foreach ($logger->getHandlers() as $handler) {
            $handler->pushProcessor(new SensitiveDataProcessor());
        }
    }
}
