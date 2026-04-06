<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class DetailedRequestLog
{
    private const MAX_STRING_LENGTH = 2000;

    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'token',
        'access_token',
        'refresh_token',
        'api_key',
        'secret',
        'client_secret',
        'authorization',
    ];

    private const SENSITIVE_HEADERS = [
        'authorization',
        'cookie',
        'set-cookie',
        'x-csrf-token',
        'x-xsrf-token',
        'x-api-key',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $startedAt = microtime(true);
        $requestId = $request->headers->get('X-Request-Id') ?? (string) Str::uuid();

        $context = [
            'request_id' => $requestId,
            'method' => $request->method(),
            'path' => $request->path(),
            'full_url' => $request->fullUrl(),
            'route_name' => $request->route()?->getName(),
            'route_action' => $request->route()?->getActionName(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'user_id' => $request->user()?->id,
            'tenant_id' => app()->bound('tenant') ? optional(app('tenant'))->id : null,
            'headers' => $this->sanitizeHeaders($request->headers->all()),
            'query' => $this->truncateStrings($this->maskSensitive($request->query())),
            'input' => $this->truncateStrings($this->maskSensitive($request->except($this->allSensitiveKeys()))),
            'files' => $this->summarizeFiles($request->allFiles()),
        ];

        try {
            $response = $next($request);
        } catch (\Throwable $e) {
            $context['duration_ms'] = (int) round((microtime(true) - $startedAt) * 1000);
            $context['exception'] = [
                'class' => get_class($e),
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ];

            Log::error('HTTP Request Failed', $context);
            throw $e;
        }

        $context['status'] = $response->getStatusCode();
        $context['duration_ms'] = (int) round((microtime(true) - $startedAt) * 1000);

        $response->headers->set('X-Request-Id', $requestId);
        Log::info('HTTP Request', $context);

        return $response;
    }

    private function sanitizeHeaders(array $headers): array
    {
        $sanitized = [];

        foreach ($headers as $key => $values) {
            $lowerKey = strtolower($key);
            if (in_array($lowerKey, self::SENSITIVE_HEADERS, true)) {
                $sanitized[$key] = ['[REDACTED]'];
                continue;
            }

            $sanitized[$key] = $this->truncateStrings($values);
        }

        return $sanitized;
    }

    private function maskSensitive($value)
    {
        if (is_array($value)) {
            $masked = [];
            foreach ($value as $key => $item) {
                if (is_string($key) && $this->isSensitiveKey($key)) {
                    $masked[$key] = '[REDACTED]';
                    continue;
                }
                $masked[$key] = $this->maskSensitive($item);
            }
            return $masked;
        }

        return $value;
    }

    private function isSensitiveKey(string $key): bool
    {
        return in_array(strtolower($key), self::SENSITIVE_KEYS, true);
    }

    private function allSensitiveKeys(): array
    {
        return self::SENSITIVE_KEYS;
    }

    private function truncateStrings($value)
    {
        if (is_array($value)) {
            $truncated = [];
            foreach ($value as $key => $item) {
                $truncated[$key] = $this->truncateStrings($item);
            }
            return $truncated;
        }

        if (is_string($value) && strlen($value) > self::MAX_STRING_LENGTH) {
            return substr($value, 0, self::MAX_STRING_LENGTH) . '...[truncated]';
        }

        return $value;
    }

    private function summarizeFiles(array $files): array
    {
        $summary = [];

        foreach ($files as $key => $file) {
            if (is_array($file)) {
                $summary[$key] = $this->summarizeFiles($file);
                continue;
            }

            $summary[$key] = [
                'original_name' => $file->getClientOriginalName(),
                'mime' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ];
        }

        return $summary;
    }
}
