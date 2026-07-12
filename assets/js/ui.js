/*
===========================================
ForuzWeb AI Chatbot
UI Manager
===========================================
*/

const messages = document.getElementById("messages");
const promptBox = document.getElementById("prompt");
const sendBtn = document.getElementById("send");

function escapeHTML(text) {
  return text
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function createMessage(type, text) {
  const wrapper = document.createElement("div");

  wrapper.className = `message ${type}`;

  const bubble = document.createElement("div");

  bubble.className = "bubble";

  bubble.innerHTML = escapeHTML(text);

  wrapper.appendChild(bubble);

  messages.appendChild(wrapper);

  scrollBottom();
}

function showTyping() {
  removeTyping();

  const wrapper = document.createElement("div");

  wrapper.className = "message ai";

  wrapper.id = "typing";

  wrapper.innerHTML = `
        <div class="bubble">
            <div class="typing">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    `;

  messages.appendChild(wrapper);

  scrollBottom();
}

function removeTyping() {
  const typing = document.getElementById("typing");

  if (typing) {
    typing.remove();
  }
}

function scrollBottom() {
  messages.scrollTop = messages.scrollHeight;
}

function clearInput() {
  promptBox.value = "";

  promptBox.focus();
}

function initWelcome() {
  createMessage(
    "ai",
    "Hello 👋\nI'm ForuzWeb AI Assistant.\nHow can I help you today?",
  );
}

document.addEventListener("DOMContentLoaded", () => {
  initWelcome();
});
