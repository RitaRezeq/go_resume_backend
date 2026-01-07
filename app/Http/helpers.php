<?php


function apiAuthResponse($message, $token, $data = null, $status = 200): \Illuminate\Http\JsonResponse
{
    return response()->json([
        'data' => $data ?: [],
        'message' => $message,
        'token' => $token,
        'status' => $status,
    ], $status);
}


function apiResponse($message, $data = null, $status = 200): \Illuminate\Http\JsonResponse
{
    return response()->json([
        'data' => $data,
        'message' => $message,
        'status' => $status,
    ], $status);
}
