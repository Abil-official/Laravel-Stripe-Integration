<?php

namespace App\Http\Controllers\Response;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ResponseController extends Controller
{
    public function sendSuccessResponse($data, $message, $code = Response::HTTP_OK)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function sendError($message, $code = Response::HTTP_BAD_REQUEST)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
        ], $code);
    }

    public function sendCreatedResponse($data, $message)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
        ], Response::HTTP_CREATED);
    }

    public function sendNoContentResponse($message)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
        ], Response::HTTP_NO_CONTENT);
    }

    public function sendMovedPermanentlyResponse($data, $message)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
        ], Response::HTTP_MOVED_PERMANENTLY);
    }

    public function sendFoundResponse($data, $message)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
        ], Response::HTTP_FOUND);
    }
}
