<?php

declare(strict_types=1);

/*
===========================================
ForuzWeb AI Chatbot
Response Helper
===========================================
*/

class Response
{
    /*
    |--------------------------------------------------------------------------
    | Success
    |--------------------------------------------------------------------------
    */

    public static function success(
        array $data = [],
        int $status = 200
    ): never
    {

        http_response_code($status);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([

            "success" => true,

            "timestamp" => time(),

            "data" => $data

        ], JSON_UNESCAPED_UNICODE);

        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | Error
    |--------------------------------------------------------------------------
    */

    public static function error(
        string $message,
        int $status = 400,
        array $extra = []
    ): never
    {

        http_response_code($status);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([

            "success" => false,

            "timestamp" => time(),

            "message" => $message,

            "data" => $extra

        ], JSON_UNESCAPED_UNICODE);

        exit;

    }

    /*
    |--------------------------------------------------------------------------
    | AI Response
    |--------------------------------------------------------------------------
    */

    public static function ai(
        string $message,
        int $tokens = 0,
        float $time = 0
    ): never
    {

        self::success([

            "message" => $message,

            "tokens" => $tokens,

            "response_time" => $time

        ]);

    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    public static function validation(
        array $errors
    ): never
    {

        self::error(

            "Validation failed.",

            422,

            $errors

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Unauthorized
    |--------------------------------------------------------------------------
    */

    public static function unauthorized(): never
    {

        self::error(

            "Unauthorized.",

            401

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Forbidden
    |--------------------------------------------------------------------------
    */

    public static function forbidden(): never
    {

        self::error(

            "Forbidden.",

            403

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Not Found
    |--------------------------------------------------------------------------
    */

    public static function notFound(): never
    {

        self::error(

            "Resource not found.",

            404

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Server Error
    |--------------------------------------------------------------------------
    */

    public static function server(
        Throwable $e = null
    ): never
    {

        if (APP_DEBUG && $e !== null) {

            self::error(

                $e->getMessage(),

                500

            );

        }

        self::error(

            "Internal Server Error.",

            500

        );

    }

}