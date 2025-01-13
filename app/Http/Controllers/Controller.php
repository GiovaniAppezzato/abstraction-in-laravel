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
        string $message = null,
        int $status = Response::HTTP_OK
    ): JsonResponse {
        if(is_null($message)) {
            $message = $this->messageSuccessDefault;
        }

        $response = [
            'message' => $message,
            'status_code' => $status,
            'is_successful' => true,
        ];

        if(!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }

    public function errorResponse(
        string $message = null,
        int $status = Response::HTTP_BAD_REQUEST,
        mixed $data = null
    ): JsonResponse {
        // @TODO: Add logging here.

        if(is_null($message)) {
            $message = $this->messageErrorDefault;
        }

        $response = [
            'message' => $message,
            'status_code' => $status,
            'is_successful' => false,
        ];

        if(!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }

    public function noContentResponse() 
    {
        return response()->noContent();
    }
}
