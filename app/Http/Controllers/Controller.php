<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

abstract class Controller
{
    protected string $messageSuccessDefault = 'Your request was successful.';

    protected string $messageErrorDefault = 'An error occurred while processing your request.';

    public function successResponse(
        mixed $data = null,
        int $status = Response::HTTP_OK
    ): JsonResponse {
        return response()->json($data ?? $this->messageSuccessDefault, $status);
    }

    public function errorResponse(
        string $message = null,
        int $status = Response::HTTP_BAD_REQUEST
    ): JsonResponse {
        // @TODO: Add logging here.

        return response()->json($message ?? $this->messageErrorDefault, $status);
    }

    public function noContentResponse()
    {
        return response()->noContent();
    }
}
