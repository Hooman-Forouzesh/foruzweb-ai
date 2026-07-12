<?php
/*
===========================================
ForuzWeb AI Chatbot
Global Functions
===========================================
*/

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| JSON Response
|--------------------------------------------------------------------------
*/

function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($data, JSON_UNESCAPED_UNICODE);

    exit;
}

/*
|--------------------------------------------------------------------------
| Generate CSRF Token
|--------------------------------------------------------------------------
*/

function csrfToken(): string
{
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {

        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));

    }

    return $_SESSION[CSRF_TOKEN_NAME];
}

/*
|--------------------------------------------------------------------------
| Validate CSRF
|--------------------------------------------------------------------------
*/

function verifyCsrf(?string $token): bool
{
    return isset($_SESSION[CSRF_TOKEN_NAME])

        && hash_equals(

            $_SESSION[CSRF_TOKEN_NAME],

            (string)$token

        );
}

/*
|--------------------------------------------------------------------------
| Clean Input
|--------------------------------------------------------------------------
*/

function clean(string $text): string
{
    return trim(strip_tags($text));
}

/*
|--------------------------------------------------------------------------
| App Log
|--------------------------------------------------------------------------
*/

function writeLog(string $message): void
{
    if (!is_dir(LOG_PATH)) {

        mkdir(LOG_PATH, 0755, true);

    }

    $file = LOG_PATH . date('Y-m-d') . '.log';

    file_put_contents(

        $file,

        "[" . date("H:i:s") . "] " . $message . PHP_EOL,

        FILE_APPEND

    );
}

/*
|--------------------------------------------------------------------------
| Random String
|--------------------------------------------------------------------------
*/

function randomString(int $length = 32): string
{
    return substr(

        bin2hex(random_bytes($length)),

        0,

        $length

    );
}

/*
|--------------------------------------------------------------------------
| Client IP
|--------------------------------------------------------------------------
*/

function clientIp(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
}

/*
|--------------------------------------------------------------------------
| Validate Message
|--------------------------------------------------------------------------
*/

function validateMessage(string $message): bool
{
    $length = mb_strlen($message);

    return $length > 0

        && $length <= CHAT_MAX_MESSAGE_LENGTH;
}

/*
|--------------------------------------------------------------------------
| HTML Escape
|--------------------------------------------------------------------------
*/

function e(string $text): string
{
    return htmlspecialchars(

        $text,

        ENT_QUOTES,

        'UTF-8'

    );
}

function success(array $data = []): never
{
    jsonResponse([
        "success" => true,
        "data" => $data
    ]);
}

function error(string $message, int $status = 400): never
{
    jsonResponse([
        "success" => false,
        "message" => $message
    ], $status);
}