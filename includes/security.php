<?php

declare(strict_types=1);

/*
===========================================
ForuzWeb AI Chatbot
Security
===========================================
*/

/*
|--------------------------------------------------------------------------
| CSRF Protection
|--------------------------------------------------------------------------
*/

function requireCsrf(): void
{
    $token = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!verifyCsrf($token)) {

        jsonResponse([
            'success' => false,
            'message' => 'Invalid CSRF Token.'
        ],403);

    }
}

/*
|--------------------------------------------------------------------------
| POST Only
|--------------------------------------------------------------------------
*/

function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        jsonResponse([
            'success' => false,
            'message' => 'Method Not Allowed.'
        ],405);

    }
}

/*
|--------------------------------------------------------------------------
| JSON Request
|--------------------------------------------------------------------------
*/

function requestBody(): array
{
    $body = file_get_contents("php://input");

    if(empty($body)){

        return [];

    }

    $json = json_decode($body,true);

    return is_array($json)
        ? $json
        : [];
}

/*
|--------------------------------------------------------------------------
| Rate Limit
|--------------------------------------------------------------------------
*/

function rateLimit(
    int $limit = 20,
    int $seconds = 60
): void
{

    $ip = clientIp();

    $key = md5($ip);

    if(!is_dir(CACHE_PATH)){

        mkdir(CACHE_PATH,0755,true);

    }

    $file = CACHE_PATH.$key.".json";

    $now = time();

    $data = [

        "time"=>$now,

        "count"=>1

    ];

    if(file_exists($file)){

        $data = json_decode(

            file_get_contents($file),

            true

        );

        if(($now-$data["time"]) < $seconds){

            $data["count"]++;

        }else{

            $data=[

                "time"=>$now,

                "count"=>1

            ];

        }

    }

    file_put_contents(

        $file,

        json_encode($data)

    );

    if($data["count"]>$limit){

        jsonResponse([

            "success"=>false,

            "message"=>"Too many requests."

        ],429);

    }

}

/*
|--------------------------------------------------------------------------
| Message Validation
|--------------------------------------------------------------------------
*/

function requireMessage(string $message): void
{

    if(!validateMessage($message)){

        jsonResponse([

            "success"=>false,

            "message"=>"Invalid message."

        ],422);

    }

}

/*
|--------------------------------------------------------------------------
| Conversation ID
|--------------------------------------------------------------------------
*/

function conversationId(): string
{

    if(empty($_SESSION["conversation"])){

        $_SESSION["conversation"]=randomString(32);

    }

    return $_SESSION["conversation"];

}

/*
|--------------------------------------------------------------------------
| Security Headers
|--------------------------------------------------------------------------
*/

function securityHeaders(): void
{

    header("X-Frame-Options: SAMEORIGIN");

    header("X-Content-Type-Options: nosniff");

    header("Referrer-Policy: no-referrer");

    header("X-XSS-Protection: 1; mode=block");

}