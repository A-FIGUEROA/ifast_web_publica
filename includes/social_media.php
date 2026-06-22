<!-- ===== CHATBOT CONFIG ===== -->
<script>
  window.iFastBotConfig = {
    apiUrl: "https://bot.pidetechnology.tech/api/chat",
    title:  "iFast Asistente",
    color:  "#0052cc"
  };
</script>

<style>
  /* ── Redes sociales (esquina inferior derecha) ── */
  .social-container {
    position: fixed; right: 20px; bottom: 20px;
    display: flex; flex-direction: column; gap: 10px; z-index: 1000;
  }
  .red-social-fb, .red-social-ig, .red-social-tt {
    width: 45px; height: 45px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white; text-decoration: none; font-size: 18px;
    transition: all 0.3s ease; box-shadow: 0 2px 10px rgba(0,0,0,0.2);
  }
  .red-social-fb:hover, .red-social-ig:hover, .red-social-tt:hover { transform: scale(1.1); }
  .red-social-fb { background: #1877F2; }
  .red-social-ig { background: linear-gradient(45deg,#405DE6,#5B51D8,#833AB4,#C13584,#E1306C,#FD1D1D); }
  .red-social-tt { background: #000; }

  /* ── WhatsApp (esquina inferior derecha) ── */
  .whatsapp-widget {
    position: fixed; bottom: 20px; right: 15px;
    z-index: 9999;
    display: flex; flex-direction: column; align-items: center; gap: 10px;
  }
  .whatsapp-toggle {
    background-color: #25d366; color: white;
    width: 55px; height: 55px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: transform 0.3s ease;
  }
  .whatsapp-toggle:hover { transform: scale(1.1); }
  .whatsapp-box {
    display: none; flex-direction: column; background: white;
    border-radius: 10px; padding: 15px;
    width: 250px; box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    position: absolute; bottom: 70px; right: 0;
  }
  .whatsapp-box p { font-size: 14px; margin-bottom: 10px; color: #222; font-weight: bold; }
  .whatsapp-box a {
    display: flex; align-items: center; gap: 10px; text-decoration: none;
    background-color: #25d366; color: white; padding: 10px;
    border-radius: 6px; margin-bottom: 10px; font-size: 0.95em;
    transition: background 0.3s ease;
  }
  .whatsapp-box a:hover { background-color: #1ebe5d; }

  /* ── Botón chatbot (centro derecha) ── */
  .chat-bot-fab {
    position: fixed;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 9999;
    width: 54px; height: 54px; border-radius: 50%;
    background: #0052cc;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; border: none; outline: none;
    box-shadow: 0 4px 16px rgba(0,82,204,0.45);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .chat-bot-fab:hover {
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 6px 20px rgba(0,82,204,0.55);
  }

  /* ── Etiqueta del botón ── */
  .chat-bot-fab::before {
    content: "Asistente iFast";
    position: absolute;
    right: 64px;
    background: #0052cc;
    color: white;
    font-size: 12px;
    font-weight: 500;
    padding: 5px 10px;
    border-radius: 20px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
  }
  .chat-bot-fab:hover::before { opacity: 1; }

  /* ── Modal de chat ── */
  .chat-modal-overlay {
    display: none;
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 99999;
    align-items: center;
    justify-content: center;
  }
  .chat-modal-overlay.open { display: flex; }

  .chat-modal {
    background: white;
    border-radius: 16px;
    width: 380px;
    max-width: 95vw;
    height: 520px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    animation: chatIn 0.25s ease;
  }
  @keyframes chatIn {
    from { transform: scale(0.92); opacity: 0; }
    to   { transform: scale(1);    opacity: 1; }
  }

  /* Header */
  .chat-modal-header {
    background: #0052cc;
    padding: 14px 16px;
    display: flex; align-items: center; gap: 10px;
    flex-shrink: 0;
  }
  .chat-modal-header .avatar {
    width: 36px; height: 36px; border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .chat-modal-header h3 { color: white; font-size: 15px; font-weight: 600; margin: 0; }
  .chat-modal-header p  { color: rgba(255,255,255,0.75); font-size: 11px; margin: 0; }
  .chat-close-btn {
    margin-left: auto; background: none; border: none;
    color: rgba(255,255,255,0.85); font-size: 22px;
    cursor: pointer; line-height: 1; padding: 0;
  }
  .chat-close-btn:hover { color: white; }

  /* Mensajes */
  .chat-messages {
    flex: 1; overflow-y: auto; padding: 16px;
    display: flex; flex-direction: column; gap: 10px;
    background: #f4f6fb;
  }
  .chat-bubble {
    max-width: 80%; padding: 10px 14px;
    border-radius: 18px; font-size: 13.5px; line-height: 1.5;
    word-break: break-word;
  }
  .chat-bubble.bot {
    background: white; color: #222;
    border-radius: 4px 18px 18px 18px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    align-self: flex-start;
  }
  .chat-bubble.user {
    background: #0052cc; color: white;
    border-radius: 18px 18px 4px 18px;
    align-self: flex-end;
  }
  .chat-bubble.typing { background: white; align-self: flex-start; padding: 12px 16px; }
  .typing-dot {
    display: inline-block; width: 7px; height: 7px;
    border-radius: 50%; background: #aaa; margin: 0 2px;
    animation: blink 1.2s infinite;
  }
  .typing-dot:nth-child(2) { animation-delay: 0.2s; }
  .typing-dot:nth-child(3) { animation-delay: 0.4s; }
  @keyframes blink {
    0%, 80%, 100% { opacity: 0.2; transform: scale(0.8); }
    40% { opacity: 1; transform: scale(1); }
  }

  /* Input */
  .chat-input-area {
    padding: 12px 14px;
    border-top: 1px solid #e8eaf0;
    display: flex; gap: 8px; align-items: center;
    background: white; flex-shrink: 0;
  }
  .chat-input-area input {
    flex: 1; border: 1.5px solid #dde1ec; border-radius: 24px;
    padding: 9px 14px; font-size: 13.5px; outline: none;
    transition: border-color 0.2s;
    font-family: inherit;
  }
  .chat-input-area input:focus { border-color: #0052cc; }
  .chat-send-btn {
    width: 38px; height: 38px; border-radius: 50%;
    background: #0052cc; border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: background 0.2s;
  }
  .chat-send-btn:hover { background: #003fa3; }
  .chat-send-btn:disabled { background: #a0b8e8; cursor: not-allowed; }
</style>

<!-- ── Botón flotante chatbot (centro derecha) ── -->
<button class="chat-bot-fab" onclick="openChatModal()" title="iFast Asistente">
  <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
       stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
  </svg>
</button>

<!-- ── Modal de chat ── -->
<div class="chat-modal-overlay" id="chatOverlay" onclick="closeChatOnOverlay(event)">
  <div class="chat-modal">

    <div class="chat-modal-header">
      <div class="avatar">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
             stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
      </div>
      <div>
        <h3>iFast Asistente</h3>
        <p>● En línea</p>
      </div>
      <button class="chat-close-btn" onclick="closeChatModal()">✕</button>
    </div>

    <div class="chat-messages" id="chatMessages">
      <div class="chat-bubble bot">
        👋 ¡Hola! Soy el asistente virtual de <strong>iFast Shipping</strong>. ¿En qué puedo ayudarte hoy?
      </div>
    </div>

    <div class="chat-input-area">
      <input type="text" id="chatInput" placeholder="Escribe tu mensaje..."
             onkeydown="if(event.key==='Enter') sendChatMessage()" />
      <button class="chat-send-btn" id="chatSendBtn" onclick="sendChatMessage()">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
             stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="22" y1="2" x2="11" y2="13"/>
          <polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </button>
    </div>

  </div>
</div>

<!-- ── Redes sociales ── -->
<div class="social-container">
  <a href="https://www.facebook.com/IFAST.Shipping.pe/?locale=es_LA" class="red-social-fb" target="_blank">
    <i class="fab fa-facebook-f"></i>
  </a>
  <a href="https://instagram.com/IFASTShipping" class="red-social-ig" target="_blank">
    <i class="fab fa-instagram"></i>
  </a>
  <a href="https://www.tiktok.com/@ifast_shipping" class="red-social-tt" target="_blank">
    <i class="fab fa-tiktok"></i>
  </a>
</div>

<!-- ── WhatsApp ── -->
<div class="whatsapp-widget">
  <div style="position: relative;">
    <div class="whatsapp-toggle" onclick="toggleWspBox(event)">
      <i class="fab fa-whatsapp"></i>
    </div>
    <div class="whatsapp-box" id="wspBox">
      <p><strong>Chatea con nosotros</strong></p>
      <a href="https://wa.link/szivx7" target="_blank"><i class="fab fa-whatsapp"></i> VENTAS</a>
      <a href="https://wa.link/886o9k" target="_blank"><i class="fab fa-whatsapp"></i> VENTAS PARA EMPRENDEDORES</a>
      <a href="https://wa.link/r79gvg" target="_blank"><i class="fab fa-whatsapp"></i> SUGERENCIAS & RECLAMOS</a>
    </div>
  </div>
</div>

<script>
  /* ── WhatsApp ── */
  function toggleWspBox(event) {
    event.stopPropagation();
    const box = document.getElementById("wspBox");
    box.style.display = box.style.display === "flex" ? "none" : "flex";
  }
  document.addEventListener("click", function(event) {
    const box = document.getElementById("wspBox");
    const toggle = document.querySelector(".whatsapp-toggle");
    if (box && box.style.display === "flex" && !box.contains(event.target) && !toggle.contains(event.target))
      box.style.display = "none";
  });
  document.querySelectorAll(".whatsapp-box a").forEach(link => {
    link.addEventListener("click", () => { document.getElementById("wspBox").style.display = "none"; });
  });

  /* ── Modal chatbot ── */
  function openChatModal() {
    document.getElementById("chatOverlay").classList.add("open");
    document.getElementById("chatInput").focus();
  }
  function closeChatModal() {
    document.getElementById("chatOverlay").classList.remove("open");
  }
  function closeChatOnOverlay(event) {
    if (event.target === document.getElementById("chatOverlay")) closeChatModal();
  }

  /* ── Enviar mensaje ── */
  async function sendChatMessage() {
    const input = document.getElementById("chatInput");
    const messages = document.getElementById("chatMessages");
    const sendBtn = document.getElementById("chatSendBtn");
    const text = input.value.trim();
    if (!text) return;

    input.value = "";
    sendBtn.disabled = true;

    // Burbuja usuario
    const userBubble = document.createElement("div");
    userBubble.className = "chat-bubble user";
    userBubble.textContent = text;
    messages.appendChild(userBubble);

    // Burbuja typing
    const typingBubble = document.createElement("div");
    typingBubble.className = "chat-bubble typing";
    typingBubble.innerHTML = '<span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span>';
    messages.appendChild(typingBubble);
    messages.scrollTop = messages.scrollHeight;

    try {
      const res = await fetch(window.iFastBotConfig.apiUrl, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: text })
      });
      const data = await res.json();
      typingBubble.remove();
      const botBubble = document.createElement("div");
      botBubble.className = "chat-bubble bot";
      botBubble.textContent = data.reply || data.message || data.response || "¿En qué más puedo ayudarte?";
      messages.appendChild(botBubble);
    } catch (e) {
      typingBubble.remove();
      const errBubble = document.createElement("div");
      errBubble.className = "chat-bubble bot";
      errBubble.textContent = "Hubo un problema al conectar. Intenta nuevamente.";
      messages.appendChild(errBubble);
    }

    sendBtn.disabled = false;
    messages.scrollTop = messages.scrollHeight;
    input.focus();
  }
</script>