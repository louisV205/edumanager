<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use PDOException;

abstract class Controller
{
    protected function listFilters(): array
    {
        return array_filter(array_intersect_key(request()->array('_filters'), array_flip(['q', 'status', 'semester_id', 'scope', 'page'])), 'is_scalar');
    }

    protected function writeFailed(PDOException $error, string $field, string $message): never
    {
        // Không ghi câu SQL và dữ liệu điểm hoặc thanh toán vào log.
        Log::error($message, [
            'route' => request()->route()?->getName(),
            'code' => $error->getCode(),
            'driver_code' => $error->errorInfo[1] ?? null,
        ]);

        throw ValidationException::withMessages([$field => $message.' Vui lòng thử lại.']);
    }
}
