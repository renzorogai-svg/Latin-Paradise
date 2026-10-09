(function () {
  'use strict';

  const socket = io();

  let mySocketId = null;
  let myUsername = '';
  let myLang = 'es';
  let targetLang = 'en';

  // DOM refs – setup
  const setupScreen = document.getElementById('setup-screen');
  const chatScreen = document.getElementById('chat-screen');
  const usernameInput = document.getElementById('username-input');
  const myLangSelect = document.getElementById('my-lang');
  const targetLangSelect = document.getElementById('target-lang');
  const enterBtn = document.getElementById('enter-btn');

  // DOM refs – chat
  const messagesDiv = document.getElementById('messages');
  const messageForm = document.getElementById('message-form');
  const messageInput = document.getElementById('message-input');
  const headerUser = document.getElementById('header-user');
  const headerLangs = document.getElementById('header-langs');
  const leaveBtn = document.getElementById('leave-btn');

  socket.on('connect', () => { mySocketId = socket.id; });

  // ── Enter chat ──
  enterBtn.addEventListener('click', enterChat);
  usernameInput.addEventListener('keydown', (e) => { if (e.key === 'Enter') enterChat(); });

  function enterChat() {
    const name = usernameInput.value.trim();
    if (!name) { usernameInput.focus(); return; }
    myUsername = name;
    myLang = myLangSelect.value;
    targetLang = targetLangSelect.value;

    socket.emit('set_username', myUsername);

    headerUser.textContent = myUsername;
    headerLangs.textContent = `${myLangSelect.options[myLangSelect.selectedIndex].text} → ${targetLangSelect.options[targetLangSelect.selectedIndex].text}`;

    setupScreen.classList.add('hidden');
    chatScreen.classList.remove('hidden');
    messageInput.focus();
  }

  // ── Leave chat ──
  leaveBtn.addEventListener('click', () => {
    chatScreen.classList.add('hidden');
    setupScreen.classList.remove('hidden');
    messagesDiv.innerHTML = '';
  });

  // ── Send message ──
  messageForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const text = messageInput.value.trim();
    if (!text) return;
    socket.emit('chat_message', {
      text,
      sourceLang: myLang,
      targetLang,
      username: myUsername,
    });
    messageInput.value = '';
  });

  // ── Receive message ──
  socket.on('chat_message', (msg) => {
    const isOwn = msg.id === socket.id;
    const wrapper = document.createElement('div');
    wrapper.className = `message-wrapper ${isOwn ? 'own' : 'other'}`;

    if (!isOwn) {
      const userEl = document.createElement('div');
      userEl.className = 'msg-username';
      userEl.textContent = escapeHtml(msg.username);
      wrapper.appendChild(userEl);
    }

    const bubble = document.createElement('div');
    bubble.className = 'msg-bubble';

    const original = document.createElement('div');
    original.className = 'msg-original';
    original.textContent = msg.text;
    bubble.appendChild(original);

    if (msg.translatedText && msg.translatedText !== msg.text) {
      const trans = document.createElement('div');
      trans.className = 'msg-translation';
      trans.textContent = msg.translatedText;
      bubble.appendChild(trans);
    } else if (msg.translatedText === null) {
      const warn = document.createElement('div');
      warn.className = 'msg-translation';
      warn.textContent = '(traducción no disponible)';
      bubble.appendChild(warn);
    }

    wrapper.appendChild(bubble);

    const time = document.createElement('div');
    time.className = 'msg-time';
    time.textContent = new Date(msg.timestamp).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    wrapper.appendChild(time);

    messagesDiv.appendChild(wrapper);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
  });

  function escapeHtml(str) {
    return str.replace(/&/g, '&amp;')
              .replace(/</g, '&lt;')
              .replace(/>/g, '&gt;')
              .replace(/"/g, '&quot;');
  }
})();
