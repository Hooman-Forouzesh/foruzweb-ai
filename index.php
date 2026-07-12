<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>ForuzWeb AI Chatbot</title>

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet" href="assets/css/chat.css">

<link rel="stylesheet" href="assets/css/mobile.css">

</head>

<body>

<aside class="chat-sidebar">

    <div class="sidebar-header">
        <button id="newChatBtn">+ New Chat</button>
    </div>

    <div id="conversationList" class="conversation-list"></div>

</aside>

<div class="fw-app">

    <aside class="fw-sidebar">

        <div class="fw-logo">

            <h2>ForuzWeb AI</h2>

        </div>

        <button class="new-chat">

            + New Chat

        </button>

        <div class="chat-history">

        </div>

    </aside>

    <main class="fw-chat">

        <div class="messages"
             id="messages">

        </div>

        <div class="input-box">

            <textarea
            id="prompt"
            placeholder="Type your message..."></textarea>

            <button
            id="send">

                Send

            </button>

        </div>

    </main>

</div>

<script src="assets/js/ui.js"></script>

<script src="assets/js/chat.js"></script>

<script src="assets/js/app.js"></script>


</body>

</html>