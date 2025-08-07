<?php

namespace App\Http\Controllers;

class ApiController extends Controller
{
    public function apiResponse($statusCode, $message, $data = null)
    {
        return response()->json([
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
}
