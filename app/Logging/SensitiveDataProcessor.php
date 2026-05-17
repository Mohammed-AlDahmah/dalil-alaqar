<?php

namespace App\Logging;

use Monolog\LogRecord;

class SensitiveDataProcessor
{
    /**
     * Patterns to redact from log messages.
     *
     * @var array<string>
     */
    private array $patterns = [
        '/[a-zA-Z0-9]{60,}/',           // Long random tokens (60+ chars)
        '/password[\"\s:=]+[^\s,}\"]+/i', // Password values in various formats
    ];

    /**
     * The replacement string for redacted values.
     */
    private string $replacement = '[REDACTED]';

    /**
     * Process a log record and redact sensitive data.
     */
    public function __invoke(LogRecord $record): LogRecord
    {
        $message = $record->message;

        foreach ($this->patterns as $pattern) {
            $message = preg_replace($pattern, $this->replacement, $message);
        }

        // Also redact sensitive data in context array
        $context = $this->redactArray($record->context);

        return $record->with(message: $message, context: $context);
    }

    /**
     * Recursively redact sensitive values in an array.
     */
    private function redactArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                foreach ($this->patterns as $pattern) {
                    $value = preg_replace($pattern, $this->replacement, $value);
                }
                $data[$key] = $value;
            } elseif (is_array($value)) {
                $data[$key] = $this->redactArray($value);
            }
        }

        return $data;
    }
}
