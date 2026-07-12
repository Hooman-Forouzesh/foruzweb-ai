<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/conversation.php';

try {

    $db = Database::connection();

    $conversation = new Conversation($db);

    $method = $_SERVER['REQUEST_METHOD'];

    /*
    ==========================================
    GET
    ==========================================
    */

    if ($method === 'GET') {

        success([
            'conversations' => $conversation->all()
        ]);

    }

    /*
    ==========================================
    POST
    ==========================================
    */

    if ($method === 'POST') {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $title = trim(
            $data['title'] ?? 'New Chat'
        );

        $id = $conversation->create($title);

        success([
            'id' => $id,
            'title' => $title
        ]);

    }

    /*
    ==========================================
    PUT
    ==========================================
    */

    if ($method === 'PUT') {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id = (int)($data['id'] ?? 0);

        $title = trim(
            $data['title'] ?? ''
        );

        if (!$id || $title === '') {

            error(
                'Invalid Request.',
                400
            );

        }

        $conversation->rename(
            $id,
            $title
        );

        success();

    }

    /*
    ==========================================
    DELETE
    ==========================================
    */

    if ($method === 'DELETE') {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id = (int)($data['id'] ?? 0);

        if (!$id) {

            error(
                'Conversation ID Required.',
                400
            );

        }

        $conversation->delete($id);

        success();

    }

    error(
        'Method Not Allowed.',
        405
    );

} catch (Throwable $e) {

    writeLog($e->getMessage());

    error(
        'Server Error.',
        500
    );

}