<?php
/*
===========================================
ForuzWeb AI Chatbot
Configuration
===========================================
*/

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Database
|--------------------------------------------------------------------------
*/

define('DB_HOST', 'localhost');

define('DB_NAME', 'foruzweb_chatbot');

define('DB_USER', 'root');

define('DB_PASS', '');

/*
|--------------------------------------------------------------------------
| Application
|--------------------------------------------------------------------------
*/

define('APP_NAME', 'ForuzWeb AI');

define('APP_VERSION', '1.0.0');

define('APP_URL', 'http://localhost/foruzweb-chatbot/');

define('APP_TIMEZONE', 'Asia/Tehran');

/*
|--------------------------------------------------------------------------
| Security
|--------------------------------------------------------------------------
*/

define('APP_DEBUG', true);

define('CSRF_TOKEN_NAME', 'fw_token');

/*
|--------------------------------------------------------------------------
| OpenRouter API
|--------------------------------------------------------------------------
|
| https://openrouter.ai/
|
*/

define('OPENROUTER_API_KEY', 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX');

define('OPENROUTER_MODEL', 'nvidia/nemotron-3-ultra-550b-a55b:free');

/*
|--------------------------------------------------------------------------
| Chat Settings
|--------------------------------------------------------------------------
*/

define('CHAT_MAX_HISTORY', 20);

define('CHAT_MAX_MESSAGE_LENGTH', 4000);

define('REQUEST_TIMEOUT', 60);

/*
|--------------------------------------------------------------------------
| Logs
|--------------------------------------------------------------------------
*/

define('LOG_PATH', __DIR__.'/storage/logs/');

define('CACHE_PATH', __DIR__.'/storage/cache/');

/*
|--------------------------------------------------------------------------
| PHP
|--------------------------------------------------------------------------
*/

date_default_timezone_set(APP_TIMEZONE);

session_start();