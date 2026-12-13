<?php

namespace App\Services;

use App\Models\ExceptionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ExceptionRecorder
{
    /**
     * Persist reportable application exceptions while ignoring validation and 4xx HTTP errors.
     *
     * @param  array<string, mixed>  $context
     */
    public function record(Throwable $exception, ?Request $request = null, array $context = []): void
    {
        if (
            $exception instanceof ValidationException
            || ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() < 500)
        ) {
            return;
        }

        $request ??= app()->bound('request') ? request() : null;
        $userAgent = $request?->userAgent();
        $routeName = $request?->route()?->getName();

        $mergedContext = array_filter([
            'route' => is_string($routeName) ? $routeName : null,
            ...$context,
        ], static fn (mixed $value): bool => $value !== null);

        try {
            ExceptionLog::query()->create([
                'user_id' => $request?->user()?->getAuthIdentifier(),
                'type' => $exception::class,
                'message' => mb_substr($exception->getMessage() !== '' ? $exception->getMessage() : $exception::class, 0, 4000),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'code' => (string) $exception->getCode(),
                'trace' => mb_substr($exception->getTraceAsString(), 0, 20000),
                'url' => $request !== null ? Str::limit($request->fullUrl(), 255, '') : null,
                'method' => $request !== null ? Str::limit($request->method(), 10, '') : null,
                'ip_address' => $request?->ip(),
                'user_agent' => is_string($userAgent) && $userAgent !== '' ? Str::limit($userAgent, 255, '') : null,
                'context' => $mergedContext === [] ? null : $mergedContext,
                'created_at' => now(),
            ]);
        } catch (Throwable $loggingException) {
            Log::critical('Could not persist an application exception.', [
                'exception' => $exception::class,
                'logging_error' => $loggingException->getMessage(),
            ]);
        }
    }
}
