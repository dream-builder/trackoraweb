<?php
namespace App\Helpers;

use Throwable;
use Illuminate\Database\QueryException;

class DatabaseErrorHandler
{
    public static function handle(Throwable $e)
    {
        // Handle PostgreSQL database errors
        if ($e instanceof QueryException) {

            $code = $e->getCode();
            $error = $e->getMessage();

            if ($code === '23505') {

                if (str_contains($error, 'schools_school_code_key')) {
                    $message = 'School code already exists.';
                } else {
                    $message = 'Duplicate record found.';
                }

                return response()->json([
                    'status' => 'error',
                    'message' => $message
                ], 409);
            }

            if ($code === '23503') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Related record does not exist.'
                ], 422);
            }

            if ($code === '23502') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'A required database field is missing.'
                ], 422);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Database operation failed.'
            ], 500);
        }

        // Handle other exceptions
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong. Please try again.'
        ], 500);
    }
}
