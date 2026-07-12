<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/security.php';

try {

    $db = Database::connection();->getConnection();

    $method = $_SERVER['REQUEST_METHOD'];

    /*
    ==========================================
    GET
    ==========================================
    */

    if ($method === 'GET') {

        $conversationId = (int)($_GET['conversation_id'] ?? 0);

        if (!$conversationId) {
            error('Conversation ID Required.', 400);
        }

        $stmt = $db->prepare("
            SELECT
                id,
                role,
                message,
                created_at
            FROM messages
            WHERE conversation_id = :conversation_id
            ORDER BY id ASC
        ");

        $stmt->execute([
            ':conversation_id' => $conversationId
        ]);

        success([
            'messages' => $stmt->fetchAll(PDO::FETCH_ASSOC)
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

        $conversationId = (int)($data['conversation_id'] ?? 0);

        $role = trim($data['role'] ?? '');

        $message = trim($data['message'] ?? '');

        if (
            !$conversationId ||
            $role === '' ||
            $message === ''
        ) {

            error('Invalid Request.', 400);

        }

        $stmt = $db->prepare("
            INSERT INTO messages
            (
                conversation_id,
                role,
                message,
                created_at
            )
            VALUES
            (
                :conversation_id,
                :role,
                :message,
                NOW()
            )
        ");

        $stmt->execute([
            ':conversation_id' => $conversationId,
            ':role'            => $role,
            ':message'         => $message
        ]);

        $touch = $db->prepare("
            UPDATE conversations
            SET updated_at = NOW()
            WHERE id = :id
        ");

        $touch->execute([
            ':id' => $conversationId
        ]);

        success([
            'message_id' => (int)$db->lastInsertId()
        ]);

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