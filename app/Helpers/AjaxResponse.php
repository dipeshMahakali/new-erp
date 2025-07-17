<?php

namespace App\Helpers;


class AjaxResponse
{
  public static function success($message = '', $data = null, $code = 200)
  {
    return response()->json([
      'success' => true,
      'error' => false,
      'code' => $code,
      'message' => $message,
      'data' => $data,
    ], $code);
  }

  public static function error($message = '', $errors = [], $code = 400)
  {
    return response()->json([
      'success' => false,
      'error' => true,
      'code' => $code,
      'message' => $message,
      'errors' => $errors,
    ], $code);
  }
}
