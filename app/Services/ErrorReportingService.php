<?php

namespace App\Services;

use App\Models\ErrorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ErrorReportingService
{
    /**
     * Sensitive payload keys that must never be stored in plain text.
     */
    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'token',
        '_token',
        'secret',
        'authorization',
    ];

    /**
     * Report an exception to both the dedicated log channel and error_logs table.
     */
    public function report(Throwable $exception, ?Request $request = null, string $level = 'error'): ?ErrorLog
    {
        $request ??= app()->bound('request') ? request() : null;

        $context = $this->buildContext($request, [
            'exception_class' => $exception::class,
            'code' => $exception->getCode(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ]);

        $this->writeToChannel($level, $exception->getMessage(), $context);

        return $this->persistRecord([
            'level' => $level,
            'exception_class' => $exception::class,
            'message' => $exception->getMessage() ?: $exception::class,
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'url' => $request?->fullUrl(),
            'method' => $request?->method(),
            'ip_address' => $request?->ip(),
            'user_id' => $request?->user()?->id,
            'trace' => mb_substr($exception->getTraceAsString(), 0, 8000),
            'context' => $context,
            'reported_at' => now(),
        ]);
    }

    /**
     * Report a structured operational or validation warning/error message.
     */
    public function reportMessage(string $level, string $message, array $extraContext = [], ?Request $request = null): ?ErrorLog
    {
        $request ??= app()->bound('request') ? request() : null;
        $context = $this->buildContext($request, $extraContext);

        $this->writeToChannel($level, $message, $context);

        return $this->persistRecord([
            'level' => $level,
            'exception_class' => null,
            'message' => $message,
            'file' => null,
            'line' => null,
            'url' => $request?->fullUrl(),
            'method' => $request?->method(),
            'ip_address' => $request?->ip(),
            'user_id' => $request?->user()?->id,
            'trace' => null,
            'context' => $context,
            'reported_at' => now(),
        ]);
    }

    private function writeToChannel(string $level, string $message, array $context): void
    {
        try {
            $logger = Log::channel('error_reporting');
            if (method_exists($logger, $level)) {
                $logger->{$level}($message, $context);
            } else {
                $logger->error($message, $context);
            }
        } catch (Throwable) {
            // Never allow logging failures to cascade.
        }
    }

    private function persistRecord(array $attributes): ?ErrorLog
    {
        try {
            if (! Schema::hasTable('error_logs')) {
                return null;
            }

            return ErrorLog::create($attributes);
        } catch (Throwable $dbException) {
            try {
                Log::channel('error_reporting')->critical('Failed to persist ErrorLog to database.', [
                    'db_error' => $dbException->getMessage(),
                ]);
            } catch (Throwable) {
                // Ignore secondary logging failure.
            }

            return null;
        }
    }

    private function buildContext(?Request $request, array $extra = []): array
    {
        $payload = [];

        if ($request) {
            $payload['route'] = $request->route()?->getName() ?? $request->path();
            $payload['user_agent'] = $request->userAgent();
            $payload['input'] = $this->sanitizeInput($request->except(self::SENSITIVE_KEYS));
        }

        return array_merge($payload, $extra);
    }

    private function sanitizeInput(array $input): array
    {
        foreach ($input as $key => $value) {
            if (in_array(strtolower((string) $key), self::SENSITIVE_KEYS, true)) {
                $input[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $input[$key] = $this->sanitizeInput($value);
            }
        }

        return $input;
    }
}
