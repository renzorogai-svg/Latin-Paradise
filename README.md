# Latin-Paradise
Chat de conversación con traductor instantáneo

## Descripción

Aplicación de chat en tiempo real con traducción instantánea de mensajes usando [LibreTranslate](https://libretranslate.com).

- Múltiples usuarios conectados simultáneamente (Socket.io)
- Cada usuario elige su idioma y el idioma al que quiere traducir
- Cada mensaje se muestra en el idioma original **y** en el idioma destino elegido
- Interfaz moderna y responsiva

## Tecnologías

- **Node.js** + **Express** – servidor HTTP
- **Socket.io** – comunicación en tiempo real
- **LibreTranslate** – traducción instantánea (API gratuita / self-hosted)

## Instalación y uso

```bash
npm install
npm start
```

Abre http://localhost:3000 en el navegador.

### Variables de entorno opcionales

| Variable | Descripción | Defecto |
|---|---|---|
| `PORT` | Puerto del servidor | `3000` |
| `LIBRE_TRANSLATE_URL` | URL de la instancia LibreTranslate | `https://libretranslate.com` |
| `LIBRE_TRANSLATE_KEY` | API key de LibreTranslate (si se requiere) | _(vacío)_ |

> **Nota:** La instancia pública de libretranslate.com puede requerir una API key gratuita. Puedes registrarte en https://libretranslate.com/register o usar una instancia self-hosted.
