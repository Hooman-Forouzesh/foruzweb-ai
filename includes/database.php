<?php
/*
===========================================
ForuzWeb AI Chatbot
Database Class
===========================================
*/

declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    public static function connection(): PDO
    {
        if (self::$instance === null) {

            try {

                self::$instance = new PDO(

                    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",

                    DB_USER,

                    DB_PASS,

                    [

                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                        PDO::ATTR_EMULATE_PREPARES => false,

                        PDO::ATTR_PERSISTENT => false

                    ]

                );

            } catch (PDOException $e) {

                if (APP_DEBUG) {

                    die(
                        "Database Connection Failed : " .
                        $e->getMessage()
                    );

                }

                die("Database Connection Failed.");

            }

        }

        return self::$instance;

    }

}