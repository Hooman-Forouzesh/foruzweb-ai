/*
===========================================
ForuzWeb AI Chatbot
Chat Manager
===========================================
*/

const Chat = (() => {
  let currentConversation = null;

  /*
    ===========================================
    Create Conversation
    ===========================================
    */

  async function create(title = "New Chat") {
    const response = await fetch("api/conversations.php", {
      method: "POST",

      headers: {
        "Content-Type": "application/json",
      },

      body: JSON.stringify({
        title: title,
      }),
    });

    const json = await response.json();

    currentConversation = json.id;

    return json;
  }

  /*
    ===========================================
    Get Conversations
    ===========================================
    */

  async function all() {
    const response = await fetch("api/conversations.php");

    return await response.json();
  }

  /*
    ===========================================
    Load Messages
    ===========================================
    */

  async function load(id) {
    currentConversation = id;

    const response = await fetch("api/messages.php?conversation_id=" + id);

    return await response.json();
  }

  /*
    ===========================================
    Save Message
    ===========================================
    */

  async function save(role, message) {
    if (!currentConversation) {
      await create();
    }

    return await fetch(
      "api/messages.php",

      {
        method: "POST",

        headers: {
          "Content-Type": "application/json",
        },

        body: JSON.stringify({
          conversation_id: currentConversation,

          role: role,

          message: message,
        }),
      },
    );
  }

  /*
    ===========================================
    Delete Conversation
    ===========================================
    */

  async function remove(id) {
    return await fetch(
      "api/conversations.php",

      {
        method: "DELETE",

        headers: {
          "Content-Type": "application/json",
        },

        body: JSON.stringify({
          id: id,
        }),
      },
    );
  }

  /*
    ===========================================
    Rename Conversation
    ===========================================
    */

  async function rename(id, title) {
    return await fetch(
      "api/conversations.php",

      {
        method: "PUT",

        headers: {
          "Content-Type": "application/json",
        },

        body: JSON.stringify({
          id: id,

          title: title,
        }),
      },
    );
  }

  return {
    create,

    all,

    load,

    save,

    remove,

    rename,

    get currentConversation() {
      return currentConversation;
    },
  };
})();

/*
===========================================
Auto Load Conversations
===========================================
*/

document.addEventListener("DOMContentLoaded", async () => {
  const list = document.getElementById("conversationList");

  if (!list) return;

  const result = await Chat.all();

  list.innerHTML = "";

  if (!result.conversations) return;

  result.conversations.forEach((chat) => {
    const item = document.createElement("div");

    item.className = "conversation-item";

    item.dataset.id = chat.id;

    item.textContent = chat.title;

    item.onclick = async () => {
      const messages = await Chat.load(chat.id);

      if (!messages.messages) return;

      chatBox.innerHTML = "";

      messages.messages.forEach((msg) => {
        createMessage(
          msg.role,

          msg.message,
        );
      });
    };

    list.appendChild(item);
  });
});

/*
===========================================
New Chat
===========================================
*/

document.getElementById("newChatBtn")?.addEventListener(
  "click",

  async () => {
    await Chat.create("New Chat");

    location.reload();
  },
);
