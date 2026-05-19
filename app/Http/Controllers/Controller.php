<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function errorResponse($validate)
    {
        $errors = [];

        foreach ($validate->errors()->messages() as $field => $errorItem) {
            $errors[$field] = $errorItem[0];
        }

        return response()->json([
            'success' => false,
            'errors' => $errors
        ]);
    }
}

