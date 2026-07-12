<?php

declare(strict_types=1);

require_once "../config.php";

require_once "../includes/database.php";
require_once "../includes/functions.php";
require_once "../includes/security.php";
require_once "../includes/response.php";
require_once "../includes/ai.php";

securityHeaders();

requirePost();

rateLimit();

try{

    $pdo = Database::connection();

    $message = clean($_POST["message"] ?? "");

    requireMessage($message);

    $conversation = conversationId();

    /*
    ===========================================
    Create Conversation
    ===========================================
    */

    $check = $pdo->prepare(

        "SELECT id
         FROM conversations
         WHERE conversation_id=?"

    );

    $check->execute([

        $conversation

    ]);

    if(!$check->fetch()){

        $insert = $pdo->prepare(

            "INSERT INTO conversations
            (
                conversation_id,
                title,
                ip_address,
                user_agent
            )
            VALUES
            (?,?,?,?)"

        );

        $insert->execute([

            $conversation,

            mb_substr($message,0,60),

            clientIp(),

            $_SERVER["HTTP_USER_AGENT"] ?? ""

        ]);

    }

    /*
    ===========================================
    Save User Message
    ===========================================
    */

    $saveUser = $pdo->prepare(

        "INSERT INTO messages
        (
            conversation_id,
            role,
            message
        )
        VALUES
        (?,?,?)"

    );

    $saveUser->execute([

        $conversation,

        "user",

        $message

    ]);

    /*
    ===========================================
    History
    ===========================================
    */

    $historyQuery = $pdo->prepare(

        "SELECT
            role,
            message
        FROM messages

        WHERE conversation_id=?

        ORDER BY id ASC

        LIMIT ?"

    );

    $historyQuery->bindValue(

        1,

        $conversation

    );

    $historyQuery->bindValue(

        2,

        CHAT_MAX_HISTORY,

        PDO::PARAM_INT

    );

    $historyQuery->execute();

    $history = $historyQuery->fetchAll();

    /*
    ===========================================
    AI
    ===========================================
    */

    $start = microtime(true);

    $ai = new AI();

    $answer = $ai->ask(

        $message,

        $history

    );

    $time = round(

        microtime(true)-$start,

        2

    );

    /*
    ===========================================
    Save Assistant
    ===========================================
    */

    $saveAI = $pdo->prepare(

        "INSERT INTO messages
        (
            conversation_id,
            role,
            message,
            tokens
        )
        VALUES
        (?,?,?,?)"

    );

    $saveAI->execute([

        $conversation,

        "assistant",

        $answer["message"],

        $answer["total_tokens"]

    ]);

    /*
    ===========================================
    API Usage
    ===========================================
    */

    $usage = $pdo->prepare(

        "INSERT INTO api_usage
        (
            conversation_id,
            model,
            prompt_tokens,
            completion_tokens,
            total_tokens,
            response_time
        )
        VALUES
        (?,?,?,?,?,?)"

    );

    $usage->execute([

        $conversation,

        OPENROUTER_MODEL,

        $answer["prompt_tokens"],

        $answer["completion_tokens"],

        $answer["total_tokens"],

        $time

    ]);

    Response::ai(

        $answer["message"],

        $answer["total_tokens"],

        $time

    );

}

catch(Throwable $e){

    writeLog(

        $e->getMessage()

    );

    Response::server($e);

}