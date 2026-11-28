<?php

namespace App\Application\Payment\Traits;

trait ResponseApiTrait 
{
    public function successResponse($data, $message = null, $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $code);
    }

}
