<?php

declare(strict_types=1);

/*
===========================================
ForuzWeb AI Chatbot
Conversation Manager
===========================================
*/

class Conversation
{
    private PDO $db;

    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }

    /*
    ===========================================
    Create Conversation
    ===========================================
    */

    public function create(string $title = "New Chat"): int
    {
        $conversationId = randomString(64);

        $sql = "
             INSERT INTO conversations
             (
                 conversation_id,
                 title,
                 ip_address,
                 user_agent,
                 created_at,
                 updated_at
             )
             VALUES
             (
                 :conversation_id,
                 :title,
                 :ip_address,
                 :user_agent,
                 NOW(),
                 NOW()
             )
         ";

         $stmt = $this->db->prepare($sql);

         $stmt->execute([

             ":conversation_id" => $conversationId,

             ":title" => $title,

             ":ip_address" => clientIp(),

            ":user_agent" => $_SERVER["HTTP_USER_AGENT"] ?? ""

         ]);

         return (int)$this->db->lastInsertId();
     }

    /*
    ===========================================
    Get Conversations
    ===========================================
    */

    public function all(): array
    {
        $stmt = $this->db->query("
            SELECT *
            FROM conversations
            ORDER BY updated_at DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    ===========================================
    Find Conversation
    ===========================================
    */

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM conversations
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([
            ":id" => $id
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /*
    ===========================================
    Rename Conversation
    ===========================================
    */

    public function rename(
        int $id,
        string $title
    ): bool
    {
        $stmt = $this->db->prepare("
            UPDATE conversations
            SET
                title = :title,
                updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ":title" => $title,
            ":id"    => $id
        ]);
    }

    /*
    ===========================================
    Update Time
    ===========================================
    */

    public function touch(int $id): void
    {
        $stmt = $this->db->prepare("
            UPDATE conversations
            SET updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            ":id" => $id
        ]);
    }

    /*
    ===========================================
    Delete Conversation
    ===========================================
    */

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM conversations
            WHERE id = :id
        ");

        return $stmt->execute([
            ":id" => $id
        ]);
    }
}