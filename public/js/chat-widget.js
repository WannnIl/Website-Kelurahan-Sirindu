(function () {
  // ⚠️ GANTI dengan URL backend Vercel kamu
  const BACKEND_URL = "https://chatbot-ai-sirindu.vercel.app/api/chat";

  // Buat sessionId unik yang bertahan selama tab browser terbuka
  const sessionId =
    sessionStorage.getItem("chatSessionId") ||
    Math.random().toString(36).substring(2);
  sessionStorage.setItem("chatSessionId", sessionId);

  // ===== Bikin elemen HTML widget secara dinamis =====
  const bubbleBtn = document.createElement("button");
  bubbleBtn.id = "chat-bubble-btn";
  bubbleBtn.innerHTML = "💬";

  const chatWindow = document.createElement("div");
  chatWindow.id = "chat-window";
  chatWindow.innerHTML = `
    <div id="chat-header">
      <span>Chat dengan Kami</span>
      <button id="chat-close-btn">&times;</button>
    </div>
    <div id="chat-messages"></div>
    <div id="chat-input-area">
      <input type="text" id="chat-input" placeholder="Ketik pesan..." />
      <button id="chat-send-btn">Kirim</button>
    </div>
  `;

  document.body.appendChild(bubbleBtn);
  document.body.appendChild(chatWindow);

  // ===== Ambil referensi elemen =====
  const closeBtn = document.getElementById("chat-close-btn");
  const messagesBox = document.getElementById("chat-messages");
  const input = document.getElementById("chat-input");
  const sendBtn = document.getElementById("chat-send-btn");

  // Pesan sapaan awal
  addMessage("Halo! Ada yang bisa kami bantu?", "bot");

  // ===== Buka / tutup jendela chat =====
  bubbleBtn.addEventListener("click", () => {
    chatWindow.classList.toggle("open");
  });

  closeBtn.addEventListener("click", () => {
    chatWindow.classList.remove("open");
  });

  // ===== Kirim pesan =====
  sendBtn.addEventListener("click", sendMessage);
  input.addEventListener("keydown", (e) => {
    if (e.key === "Enter") sendMessage();
  });

  async function sendMessage() {
    const text = input.value.trim();
    if (!text) return;

    addMessage(text, "user");
    input.value = "";

    const typingEl = addTypingIndicator();

    try {
      const res = await fetch(BACKEND_URL, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ sessionId, message: text }),
      });

      const data = await res.json();
      typingEl.remove();

      if (data.reply) {
        addMessage(data.reply, "bot");
      } else {
        addMessage("Maaf, terjadi kesalahan. Coba lagi.", "bot");
      }
    } catch (err) {
      typingEl.remove();
      addMessage("Maaf, tidak bisa terhubung ke server.", "bot");
    }
  }

  // ===== Helper: tambah bubble pesan =====
  function addMessage(text, sender) {
    const msgEl = document.createElement("div");
    msgEl.className = `chat-msg chat-msg-${sender}`;
    msgEl.textContent = text;
    messagesBox.appendChild(msgEl);
    messagesBox.scrollTop = messagesBox.scrollHeight;
    return msgEl;
  }

  function addTypingIndicator() {
    const el = document.createElement("div");
    el.className = "chat-msg-typing";
    el.textContent = "Mengetik...";
    messagesBox.appendChild(el);
    messagesBox.scrollTop = messagesBox.scrollHeight;
    return el;
  }
})();
