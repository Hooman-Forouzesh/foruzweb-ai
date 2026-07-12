/*
===========================================
ForuzWeb AI Chatbot
App Controller
===========================================
*/

let currentConversation = null;

sendBtn.addEventListener("click", sendMessage);

promptBox.addEventListener("keydown", function (e) {
  if (e.key === "Enter" && !e.shiftKey) {
    e.preventDefault();

    sendMessage();
  }
});

async function sendMessage() {
  const text = promptBox.value.trim();

  if (text === "") return;

  if (!Chat.currentConversation) {
    const chat = await Chat.create("New Chat");

    currentConversation = chat.id;
  }

  createMessage("user", text);

  await Chat.save("user", text);

  clearInput();

  showTyping();

  try {
    const form = new FormData();

    form.append("message", text);

    form.append("conversation_id", Chat.currentConversation);

    const response = await fetch("api/send.php", {
      method: "POST",

      body: form,
    });

    const json = await response.json();

    removeTyping();

    if (!json.success) {
      createMessage(
        "ai",

        json.message ?? "Unknown Error",
      );

      return;
    }

    createMessage(
      "ai",

      json.data.message,
    );

    await Chat.save(
      "assistant",

      json.data.message,
    );
  } catch (error) {
    removeTyping();

    createMessage(
      "ai",

      "Connection Error.",
    );

    console.error(error);
  }
}

window.Chat = Chat;
