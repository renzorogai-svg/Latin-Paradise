const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const fetch = require('node-fetch');
const path = require('path');

const app = express();
const server = http.createServer(app);
const io = new Server(server);

const PORT = process.env.PORT || 3000;
const LIBRE_TRANSLATE_URL = process.env.LIBRE_TRANSLATE_URL || 'https://libretranslate.com';
const LIBRE_TRANSLATE_KEY = process.env.LIBRE_TRANSLATE_KEY || '';

app.use(express.static(path.join(__dirname, 'public')));

async function translate(text, sourceLang, targetLang) {
  if (sourceLang === targetLang) return text;
  try {
    const body = { q: text, source: sourceLang, target: targetLang, format: 'text' };
    if (LIBRE_TRANSLATE_KEY) body.api_key = LIBRE_TRANSLATE_KEY;

    const response = await fetch(`${LIBRE_TRANSLATE_URL}/translate`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body),
    });

    if (!response.ok) return null;
    const data = await response.json();
    return data.translatedText || null;
  } catch {
    return null;
  }
}

io.on('connection', (socket) => {
  console.log(`User connected: ${socket.id}`);

  socket.on('set_username', (username) => {
    socket.data.username = username || 'Anónimo';
    console.log(`${socket.id} set username: ${socket.data.username}`);
  });

  socket.on('chat_message', async ({ text, sourceLang, targetLang, username }) => {
    const safeText = String(text).slice(0, 1000);
    const safeSource = String(sourceLang || 'es').slice(0, 10);
    const safeTarget = String(targetLang || 'en').slice(0, 10);
    const safeUser = String(username || socket.data.username || 'Anónimo').slice(0, 50);

    const translatedText = await translate(safeText, safeSource, safeTarget);

    io.emit('chat_message', {
      id: socket.id,
      username: safeUser,
      text: safeText,
      sourceLang: safeSource,
      translatedText,
      targetLang: safeTarget,
      timestamp: Date.now(),
    });
  });

  socket.on('disconnect', () => {
    console.log(`User disconnected: ${socket.id}`);
  });
});

server.listen(PORT, () => {
  console.log(`Latin-Paradise chat running at http://localhost:${PORT}`);
});
