<?php
/*
 *  19/08/2026    desde mi PC
 * 
 */
date_default_timezone_set('America/Caracas');

$nombre = trim((string) ($_REQUEST['nombre'] ?? $_GET['nombre'] ?? ''));
$nombre = $nombre !== '' ? $nombre : 'tu guía';

$foto = basename((string) ($_GET['foto'] ?? ''));
$extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$extension = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
$rutaFoto = __DIR__ . DIRECTORY_SEPARATOR . 'fotos' . DIRECTORY_SEPARATOR . $foto;
$fotoValida = $foto !== ''
	&& in_array($extension, $extensionesPermitidas, true)
	&& is_file($rutaFoto);

$nombreSeguro = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');

$nombreArchivo = strtolower(strtr($nombre, [
	'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
	'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n',
]));
$nombreArchivo = trim((string) preg_replace('/[^a-z0-9]+/', '_', $nombreArchivo), '_');
$nombreArchivo = $nombreArchivo !== '' ? $nombreArchivo : 'guia';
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
	$emisor = trim((string) ($_POST['emisor'] ?? 'usuario'));

	if ($mensaje === '') {
		http_response_code(422);
		header('Content-Type: application/json; charset=UTF-8');
		echo json_encode(['error' => 'El mensaje no puede estar vacio.']);
		exit;
	}

	$fecha = date('Y-m-d H:i:s');

	if (strtolower($emisor) === 'guia') {
		$mensajeEnIngles = trim((string) ($_POST['mensaje_en'] ?? ''));
		$registro = "[$fecha] {$nombre}: $mensaje\n";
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
		echo json_encode(['respuesta' => $mensajeEnIngles !== '' ? $mensajeEnIngles : $mensaje, 'tipo' => 'guia']);
		exit;
	}

	$registro = "[$fecha] Usuario: $mensaje\n";

	if (file_put_contents($rutaConversacion, $registro, FILE_APPEND | LOCK_EX) === false) {
		http_response_code(500);
		header('Content-Type: application/json; charset=UTF-8');
		echo json_encode(['error' => 'No se pudo guardar la conversacion.']);
		exit;
	}

	header('Content-Type: application/json; charset=UTF-8');
	echo json_encode([
		'ok' => true,
		'mensajeTraducido' => $mensajeTraducido,
		'tipo' => 'usuario',
	]);
	exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Chat con <?= $nombreSeguro ?> | Latin Paradise</title>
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
			--blanco-suave: #f5f6f6;
			--linea: #d1d7db;
		}

		* { box-sizing: border-box; }

		body {
			min-height: 100vh;
			margin: 0;
			color: var(--tinta);
			background: var(--fondo);
			font-family: 'Segoe UI', Tahoma, sans-serif;
		}

		.marca {
			padding: 18px 24px 12px;
			color: var(--blanco);
			background: var(--header-chat);
			font-size: 0.72rem;
			font-weight: 700;
			letter-spacing: 0.18em;
			text-transform: uppercase;
		}

		.chat {
			width: min(820px, calc(100% - 32px));
			margin: 18px auto 28px;
			padding: 0;
			background: var(--fondo-panel);
			border: 1px solid var(--linea);
			border-radius: 18px;
			box-shadow: 0 12px 28px rgba(17, 27, 33, 0.12);
			overflow: hidden;
		}

		.encabezado-chat {
			display: flex;
			align-items: center;
			justify-content: flex-start;
			gap: 16px;
			padding: 18px 22px;
			background: var(--header-chat);
			color: var(--blanco);
		}

		h1 {
			margin: 0;
			font-size: clamp(1.2rem, 2vw, 1.6rem);
			font-weight: 600;
			line-height: 1.2;
		}

		.perfil-foto {
			width: 52px;
			height: 52px;
			flex: 0 0 auto;
			object-fit: cover;
			border: 2px solid rgba(255,255,255,0.5);
			border-radius: 50%;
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

		.campo-chat {
			display: flex;
			gap: 10px;
			padding: 10px 14px 14px;
			background: #f0f2f5;
			border-top: 1px solid var(--linea);
		}

		.campo-chat input {
			min-width: 0;
			flex: 1;
			padding: 14px 16px;
			color: var(--tinta);
			background: var(--blanco);
			border: 0;
			border-radius: 999px;
			font: 1rem 'Segoe UI', sans-serif;
			outline: 0;
		}

		.campo-chat button {
			padding: 0 18px;
			color: var(--blanco);
			background: var(--verde);
			border: 0;
			border-radius: 999px;
			font: 600 0.9rem 'Segoe UI', sans-serif;
			cursor: pointer;
		}

		.campo-chat button:hover { background: #1ebc5b; }

		.volver {
		display: inline-block;
		margin-bottom: 28px;
			color: var(--coral);
			font-family: 'Trebuchet MS', sans-serif;
			font-size: 0.9rem;
			font-weight: bold;
			text-decoration: none;
		}

		.volver:hover { text-decoration: underline; }

		@media (max-width: 520px) {
			.marca { padding: 22px 16px; }
			.chat { margin-top: 5vh; padding: 24px 20px; }
			.encabezado-chat { gap: 14px; }
			.perfil-foto { width: 76px; height: 76px; }
		}
	</style>
</head>
<body>
	<div class="marca">Latin Paradise / Aula</div>
	<main class="chat">
		<a class="volver" href="inicio.php">&larr; Volver a los perfiles</a>
		<div class="encabezado-chat">
			<?php if ($fotoValida): ?>
				<img class="perfil-foto" src="fotos/<?= rawurlencode($foto) ?>" alt="Foto de <?= $nombreSeguro ?>">
			<?php endif; ?>
			<div>
				<h1><?= $nombreSeguro ?></h1>
				<div class="estado-chat">En línea</div>
			</div>
		</div>
		<div class="mensajes" id="mensajes" aria-live="polite"></div>
		<form class="campo-chat" id="formulario-chat">
			<input id="mensaje" type="text" placeholder="Escribe tu mensaje..." autocomplete="off" aria-label="Mensaje de chat" required>
			<button type="submit">Enviar</button>
		</form>
	</main>
	<script>
		const formulario = document.getElementById('formulario-chat');
		const campoMensaje = document.getElementById('mensaje');
		const mensajes = document.getElementById('mensajes');
		const nombreGuia = <?= json_encode($nombre, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

		const formatearHora = (fechaTexto) => {
			if (!fechaTexto) return '';
			const [fechaParte, horaParte] = String(fechaTexto).split(' ');
			if (!fechaParte || !horaParte) return '';
			const [hora, minuto] = horaParte.split(':');
			if (!hora || !minuto) return '';
			return `${String(hora).padStart(2, '0')}:${String(minuto).padStart(2, '0')}`;
		};

		const renderMensajes = (lista) => {
			mensajes.innerHTML = '';
			const mensajesVisibles = (lista || []).filter((item) => item.emisor === 'Usuario' || item.emisor === 'Camila (EN)');

			mensajesVisibles.forEach((item) => {
				const esUsuario = item.emisor === 'Usuario';
				const contenedor = document.createElement('div');
				contenedor.className = `mensaje-wrap ${esUsuario ? 'usuario' : 'guia'}`;

				const burbuja = document.createElement('div');
				burbuja.className = `mensaje-bubble ${esUsuario ? 'usuario' : 'guia'}`;

				const linea = document.createElement('p');
				linea.className = 'mensaje';
				linea.textContent = item.mensaje;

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
				burbuja.appendChild(meta);
				contenedor.appendChild(burbuja);
				mensajes.appendChild(contenedor);
			});
		};

		const cargarMensajes = async () => {
			try {
				const respuesta = await fetch(`${window.location.pathname}?accion=leer&nombre=${encodeURIComponent(nombreGuia)}`);
				const datos = await respuesta.json();
				if (!respuesta.ok) {
					throw new Error('No se pudieron cargar los mensajes.');
				}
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
				const respuesta = await fetch(window.location.href, {
					method: 'POST',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: new URLSearchParams({ mensaje: texto }),
				});
				const datos = await respuesta.json();
				if (!respuesta.ok) throw new Error(datos.error || 'No se pudo enviar el mensaje.');
				await cargarMensajes();
			} catch (error) {
				const mensajeError = document.createElement('p');
				mensajeError.className = 'mensaje guia';
				mensajeError.textContent = error.message || 'No se pudo guardar el mensaje. Intentalo de nuevo.';
				mensajes.appendChild(mensajeError);
			}

			campoMensaje.focus();
		});

		cargarMensajes();
		setInterval(cargarMensajes, 2500);
	</script>
</body>
</html>
