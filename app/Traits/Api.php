<?php
namespace App\Traits;

trait Api
{

     public function apiResponse($statusCode, $message, $data = null)
    {
        return response()->json([
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
}