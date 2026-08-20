<?php
/*
 *  19/08/2026    desde mi PC
 * Chat con Camila
 * 
 * Este script permite la interacción en tiempo real con la usuaria Camila.
 * Los mensajes se almacenan en un archivo de texto específico para cada usuario.
 * 
 * Requisitos:
 * - PHP 7.0 o superior
 * - Acceso de escritura al directorio 'chats'
 * 
 * Funcionalidades:
 * - Leer mensajes existentes desde el archivo de chat.
 * - Enviar nuevos mensajes y guardarlos en el archivo.
 * - Traducción automática de mensajes al español utilizando la API de MyMemory.
 *
*/
date_default_timezone_set('America/Caracas');

$nombre = trim((string) ($_GET['nombre'] ?? 'Camila'));
$nombre = $nombre !== '' ? $nombre : 'Camila';
$nombreSeguro = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');

$nombreArchivo = strtolower(strtr($nombre, [
	'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
	'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n',
]));
$nombreArchivo = trim((string) preg_replace('/[^a-z0-9]+/', '_', $nombreArchivo), '_');
$nombreArchivo = $nombreArchivo !== '' ? $nombreArchivo : 'camila';
$rutaConversacion = __DIR__ . DIRECTORY_SEPARATOR . 'chats' . DIRECTORY_SEPARATOR . 'chat_' . $nombreArchivo . '.txt';

function leerConversacion(string $ruta): array
{
	if (!is_file($ruta)) {
		return [];
	}

	$contenido = @file_get_contents($ruta);
	if ($contenido === false || trim($contenido) === '') {
		return [];
	}

	$lineas = preg_split('/\r\n|\r|\n/', $contenido);
	$mensajes = [];

	foreach ($lineas as $linea) {
		$linea = trim((string) $linea);
		if ($linea === '') {
			continue;
		}

		if (preg_match('/^\[(.*)\]\s+(.*?):\s*(.*)$/', $linea, $coincidencias) === 1) {
			$mensajes[] = [
				'fecha' => $coincidencias[1],
				'emisor' => trim($coincidencias[2]),
				'mensaje' => trim($coincidencias[3]),
			];
		}
	}

	return $mensajes;
}

if (isset($_GET['accion']) && $_GET['accion'] === 'leer') {
	header('Content-Type: application/json; charset=UTF-8');
	echo json_encode(['mensajes' => leerConversacion($rutaConversacion)]);
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$mensaje = trim((string) ($_POST['mensaje'] ?? ''));
	if ($mensaje === '') {
		http_response_code(422);
		header('Content-Type: application/json; charset=UTF-8');
		echo json_encode(['error' => 'El mensaje no puede estar vacio.']);
		exit;
	}

	$fecha = date('Y-m-d H:i:s');
	$registro = "[$fecha] {$nombre}: $mensaje\n";
	$mensajeEnIngles = trim((string) ($_POST['mensaje_en'] ?? ''));
	if ($mensajeEnIngles !== '') {
		$registro .= "[$fecha] {$nombre} (EN): $mensajeEnIngles\n";
	}

	if (file_put_contents($rutaConversacion, $registro, FILE_APPEND | LOCK_EX) === false) {
		http_response_code(500);
		header('Content-Type: application/json; charset=UTF-8');
		echo json_encode(['error' => 'No se pudo guardar la conversacion.']);
		exit;
	}

	header('Content-Type: application/json; charset=UTF-8');
	echo json_encode(['ok' => true]);
	exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Chat con <?= $nombreSeguro ?></title>
	<style>
		:root {
			--tinta: #111b21;
			--muted: #667781;
			--fondo: #e5ddd5;
			--fondo-panel: #f0f2f5;
			--header-chat: #075e54;
			--verde: #25d366;
			--verde-oscuro: #128c7e;
			--blanco: #ffffff;
			--linea: #d1d7db;
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			font-family: 'Segoe UI', Tahoma, sans-serif;
			background: var(--fondo);
			color: var(--tinta);
		}
		.chat {
			max-width: 820px;
			margin: 18px auto 28px;
			padding: 0;
			background: var(--fondo-panel);
			border: 1px solid var(--linea);
			border-radius: 18px;
			box-shadow: 0 12px 28px rgba(17, 27, 33, 0.12);
			overflow: hidden;
		}
		.header {
			display: flex;
			justify-content: flex-start;
			align-items: center;
			gap: 16px;
			padding: 18px 22px;
			background: var(--header-chat);
			color: var(--blanco);
		}
		h1 {
			margin: 0;
			font-size: clamp(1.2rem, 2vw, 1.6rem);
			font-weight: 600;
		}
		.estado-chat {
			margin-top: 3px;
			font-size: 0.76rem;
			color: rgba(255,255,255,0.8);
		}
		.avatar {
			width: 52px;
			height: 52px;
			display: grid;
			place-items: center;
			border-radius: 50%;
			background: rgba(255,255,255,0.2);
			font-size: 1.25rem;
			font-weight: bold;
		}
		.mensajes {
			display: flex;
			flex-direction: column;
			gap: 10px;
			min-height: 420px;
			padding: 20px 18px;
			background-image: linear-gradient(rgba(255,255,255,0.04), rgba(255,255,255,0.04)), url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23dfe6ea" fill-opacity="0.45"%3E%3Cpath d="M0 60h60V0H0z" fill="none"/%3E%3Ccircle cx="45" cy="15" r="1.5"/%3E%3Ccircle cx="15" cy="45" r="1.5"/%3E%3Ccircle cx="30" cy="30" r="1.5"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
			background-color: #f0f2f5;
		}
		.mensaje-wrap {
			display: flex;
			justify-content: flex-start;
			max-width: 80%;
		}
		.mensaje-wrap.usuario {
			align-self: flex-end;
			justify-content: flex-end;
		}
		.mensaje-wrap.guia {
			align-self: flex-start;
		}
		.mensaje-bubble {
			display: inline-flex;
			flex-direction: column;
			max-width: 100%;
			padding: 8px 10px 6px;
			box-shadow: 0 1px 0.5px rgba(11,20,26,0.13);
			word-break: break-word;
		}
		.mensaje-bubble.usuario {
			background: linear-gradient(180deg, #d9fdd3, #b7f7ab);
			color: var(--tinta);
			border-radius: 10px 10px 2px 10px;
		}
		.mensaje-bubble.guia {
			background: var(--blanco);
			color: var(--tinta);
			border-radius: 10px 10px 10px 2px;
		}
		.mensaje {
			margin: 0;
			font-size: 0.98rem;
			line-height: 1.45;
		}
		.mensaje-traduccion {
			margin: 5px 0 0;
			font-size: 0.74rem;
			color: rgba(17, 27, 33, 0.58);
			line-height: 1.3;
			font-style: italic;
			display: none;
		}
		.mensaje-meta {
			display: flex;
			justify-content: flex-end;
			align-items: center;
			gap: 4px;
			margin-top: 2px;
			font-size: 0.68rem;
			color: rgba(17, 27, 33, 0.55);
		}
		.mensaje-meta .estado {
			font-weight: 700;
			color: var(--verde-oscuro);
		}
		.formulario {
			display: flex;
			gap: 10px;
			padding: 10px 14px 14px;
			background: #f0f2f5;
			border-top: 1px solid var(--linea);
		}
		.formulario input {
			flex: 1;
			padding: 14px 16px;
			border: 0;
			border-radius: 999px;
			outline: 0;
			font: 1rem 'Segoe UI', sans-serif;
			background: var(--blanco);
		}
		.formulario button {
			padding: 0 18px;
			border: 0;
			border-radius: 999px;
			background: var(--verde);
			color: var(--blanco);
			font: 600 0.9rem 'Segoe UI', sans-serif;
			cursor: pointer;
		}
		.enlace {
			display: inline-block;
			padding: 16px 18px 0;
			color: var(--blanco);
			text-decoration: none;
			font-weight: 600;
		}
	</style>
</head>
<body>
	<main class="chat">
		<div class="header">
			<div class="avatar">C</div>
			<div>
				<h1>Chat con usuario</h1>
				<div class="estado-chat">En línea</div>
			</div>
		</div>
		<div id="mensajes" class="mensajes" aria-live="polite"></div>
		<form id="formulario-chat" class="formulario">
			<input id="mensaje" type="text" placeholder="Escribe un mensaje para el usuario..." autocomplete="off" required>
			<button type="submit">Enviar</button>
		</form>
	</main>
	<script>
		const nombreGuia = <?= json_encode($nombre, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
		const mensajes = document.getElementById('mensajes');
		const formulario = document.getElementById('formulario-chat');
		const campoMensaje = document.getElementById('mensaje');
		const cacheTraduccionesEs = new Map();
		const traduccionesPendientesEs = new Map();

		const formatearHora = (fechaTexto) => {
			if (!fechaTexto) return '';
			const [fechaParte, horaParte] = String(fechaTexto).split(' ');
			if (!fechaParte || !horaParte) return '';
			const [hora, minuto] = horaParte.split(':');
			if (!hora || !minuto) return '';
			return `${String(hora).padStart(2, '0')}:${String(minuto).padStart(2, '0')}`;
		};

		const traducirAlIngles = async (texto) => {
			const url = 'https://api.mymemory.translated.net/get?q=' + encodeURIComponent(texto)
				+ '&langpair=es|en';
			const respuesta = await fetch(url);
			const datos = await respuesta.json();
			return datos?.responseData?.translatedText || datos?.matches?.[0]?.translation || texto;
		};

		const traducirAlEspanol = async (texto) => {
			const url = 'https://api.mymemory.translated.net/get?q=' + encodeURIComponent(texto)
				+ '&langpair=en|es';
			const respuesta = await fetch(url);
			const datos = await respuesta.json();
			const traduccion = datos?.responseData?.translatedText || datos?.matches?.[0]?.translation || texto;
			if (typeof traduccion === 'string' && traduccion.toLowerCase().includes('invalid source language')) {
				return texto;
			}
			return traduccion;
		};

		const normalizarTexto = (texto) => {
			return String(texto || '')
				.toLowerCase()
				.replace(/\s+/g, ' ')
				.trim();
		};

		const esRespuestaTecnicaInvalida = (texto) => {
			const valor = normalizarTexto(texto);
			if (!valor) return false;
			return valor.includes('invalid source language')
				|| valor.includes('langpair=')
				|| valor.includes('using 2 letter iso');
		};

		const claveTraduccionEs = (texto) => `es_v2:${normalizarTexto(texto)}`;

		const leerCacheSesion = (clave) => {
			try {
				return window.sessionStorage.getItem(clave);
			} catch (error) {
				return null;
			}
		};

		const guardarCacheSesion = (clave, valor) => {
			try {
				window.sessionStorage.setItem(clave, valor);
			} catch (error) {
				// If sessionStorage is not available, memory cache still works.
			}
		};

		const obtenerTraduccionAlEspanol = async (texto) => {
			const clave = claveTraduccionEs(texto);
			if (clave === 'es_v2:') {
				return '';
			}

			if (cacheTraduccionesEs.has(clave)) {
				return cacheTraduccionesEs.get(clave);
			}

			const valorSesion = leerCacheSesion(clave);
			if (valorSesion !== null) {
				if (esRespuestaTecnicaInvalida(valorSesion)) {
					return texto;
				}
				cacheTraduccionesEs.set(clave, valorSesion);
				return valorSesion;
			}

			if (traduccionesPendientesEs.has(clave)) {
				return traduccionesPendientesEs.get(clave);
			}

			const promesa = traducirAlEspanol(texto)
				.then((traduccion) => {
					if (esRespuestaTecnicaInvalida(traduccion)) {
						return texto;
					}
					cacheTraduccionesEs.set(clave, traduccion);
					guardarCacheSesion(clave, traduccion);
					return traduccion;
				})
				.finally(() => {
					traduccionesPendientesEs.delete(clave);
				});

			traduccionesPendientesEs.set(clave, promesa);
			return promesa;
		};

		const renderMensajes = (lista) => {
			mensajes.innerHTML = '';
			const mensajesVisibles = (lista || []).filter((item) => item.emisor === 'Usuario' || item.emisor === 'Camila');

			mensajesVisibles.forEach((item) => {
				const esUsuario = item.emisor === 'Usuario';
				const contenedor = document.createElement('div');
				contenedor.className = `mensaje-wrap ${esUsuario ? 'usuario' : 'guia'}`;

				const burbuja = document.createElement('div');
				burbuja.className = `mensaje-bubble ${esUsuario ? 'usuario' : 'guia'}`;

				const linea = document.createElement('p');
				linea.className = 'mensaje';
				linea.textContent = item.mensaje;

				const traduccion = document.createElement('div');
				traduccion.className = 'mensaje-traduccion';
				traduccion.textContent = 'ES: traduciendo...';

				if (esUsuario) {
					obtenerTraduccionAlEspanol(item.mensaje)
						.then((textoTraducido) => {
							if (esRespuestaTecnicaInvalida(textoTraducido)) {
								traduccion.textContent = '';
								traduccion.style.display = 'none';
								return;
							}

							if (normalizarTexto(textoTraducido) === normalizarTexto(item.mensaje)) {
								traduccion.textContent = '';
								traduccion.style.display = 'none';
								return;
							}

							traduccion.textContent = `ES: ${textoTraducido}`;
							traduccion.style.display = 'block';
						})
						.catch(() => {
							traduccion.textContent = 'ES: traduccion no disponible';
							traduccion.style.display = 'block';
						});
				}

				const meta = document.createElement('div');
				meta.className = 'mensaje-meta';
				const hora = document.createElement('span');
				hora.textContent = formatearHora(item.fecha);
				meta.appendChild(hora);

				if (esUsuario) {
					const estado = document.createElement('span');
					estado.className = 'estado';
					estado.textContent = '✓✓';
					meta.appendChild(estado);
				}

				burbuja.appendChild(linea);
				if (esUsuario) {
					burbuja.appendChild(traduccion);
				}
				burbuja.appendChild(meta);
				contenedor.appendChild(burbuja);
				mensajes.appendChild(contenedor);
			});
		};

		const cargarMensajes = async () => {
			try {
				const respuesta = await fetch(`chat.php?nombre=${encodeURIComponent(nombreGuia)}&accion=leer`);
				const datos = await respuesta.json();
				if (!respuesta.ok) throw new Error('No se pudieron cargar los mensajes.');
				renderMensajes(datos.mensajes || []);
			} catch (error) {
				console.error(error);
			}
		};

		formulario.addEventListener('submit', async (evento) => {
			evento.preventDefault();
			const texto = campoMensaje.value.trim();
			if (!texto) return;

			campoMensaje.value = '';
			try {
				const mensajeEnIngles = await traducirAlIngles(texto);
				const respuesta = await fetch('chat.php?nombre=' + encodeURIComponent(nombreGuia), {
					method: 'POST',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: new URLSearchParams({ mensaje: texto, emisor: 'guia', nombre: nombreGuia, mensaje_en: mensajeEnIngles })
				});
				const datos = await respuesta.json();
				if (!respuesta.ok) throw new Error(datos.error || 'No se pudo enviar el mensaje.');
				await cargarMensajes();
			} catch (error) {
				const linea = document.createElement('p');
				linea.className = 'mensaje guia';
				linea.textContent = error.message || 'No se pudo enviar el mensaje.';
				mensajes.appendChild(linea);
			}
		});

		cargarMensajes();
		setInterval(cargarMensajes, 2500);
	</script>
</body>
</html>
