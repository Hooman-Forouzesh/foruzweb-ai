/*
==================================================
ForuzWeb AI Chatbot
Database Installation
Version 1.0.0
==================================================
*/

CREATE DATABASE IF NOT EXISTS foruzweb_chatbot
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE foruzweb_chatbot;





/*
==================================================
Conversations
==================================================
*/

CREATE TABLE conversations (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

conversation_id VARCHAR(64) NOT NULL UNIQUE,

title VARCHAR(255) DEFAULT 'New Chat',

ip_address VARCHAR(45),

user_agent TEXT,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
ON UPDATE CURRENT_TIMESTAMP

);





/*
==================================================
Messages
==================================================
*/

CREATE TABLE messages (

id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

conversation_id VARCHAR(64) NOT NULL,

role ENUM('user','assistant','system') NOT NULL,

message LONGTEXT NOT NULL,

tokens INT UNSIGNED DEFAULT 0,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

INDEX(conversation_id),

CONSTRAINT fk_messages_conversation

FOREIGN KEY (conversation_id)

REFERENCES conversations(conversation_id)

ON DELETE CASCADE

);





/*
==================================================
Settings
==================================================
*/

CREATE TABLE settings (

id INT PRIMARY KEY AUTO_INCREMENT,

setting_key VARCHAR(150) UNIQUE,

setting_value LONGTEXT,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
ON UPDATE CURRENT_TIMESTAMP

);





/*
==================================================
Logs
==================================================
*/

CREATE TABLE logs (

id BIGINT AUTO_INCREMENT PRIMARY KEY,

level VARCHAR(20),

message TEXT,

context LONGTEXT,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);





/*
==================================================
API Usage
==================================================
*/

CREATE TABLE api_usage (

id BIGINT AUTO_INCREMENT PRIMARY KEY,

conversation_id VARCHAR(64),

model VARCHAR(120),

prompt_tokens INT,

completion_tokens INT,

total_tokens INT,

response_time FLOAT,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);





/*
==================================================
Default Settings
==================================================
*/

INSERT INTO settings
(setting_key,setting_value)

VALUES

('site_name','ForuzWeb AI'),

('theme','dark'),

('language','en'),

('max_history','20'),

('model','meta-llama/llama-3.3-70b-instruct:free'),

('temperature','0.7'),

('stream','1'),

('maintenance','0');