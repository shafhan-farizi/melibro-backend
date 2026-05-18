<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse {
    protected function successResponse(string $message, $data = null, int $code = 200): JsonResponse {
        $response = [
            'success' => true,
            'message' => $message
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    protected function errorResponse(string $message, int $code, $errors = null): JsonResponse {
         $response = [
            'success' => false,
            'message' => $message
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}