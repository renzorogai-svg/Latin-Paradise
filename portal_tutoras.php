<?php
/*
 *  26/08/2026    desde mi PC
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nombre = trim((string) ($_POST['nombre'] ?? ''));

	if ($nombre === '') {
		$error = 'Debes escribir el nombre de la tutora o instructora.';
	} else {
		$nombreUrl = rawurlencode($nombre);
		header('Location: chat_tutoras.php?nombre=' . $nombreUrl);
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Portal de Tutorías</title>
	<style>
		:root {
			--verde: #0d8d6c;
			--verde-fuerte: #0a6d57;
			--blanco: #ffffff;
			--fondo: #f4f7f6;
			--texto: #14231f;
			--gris: #dfe7e4;
			--rojo: #c84343;
		}

		* { box-sizing: border-box; }

		body {
			margin: 0;
			min-height: 100vh;
			display: grid;
			place-items: center;
			font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
			background: linear-gradient(135deg, #edf7f4 0%, #dfeee9 100%);
			color: var(--texto);
		}

		.panel {
			width: min(92vw, 520px);
			background: var(--blanco);
			border: 1px solid var(--gris);
			border-radius: 20px;
			box-shadow: 0 18px 40px rgba(13, 141, 108, 0.12);
			padding: 32px 28px;
		}

		.titulo {
			margin: 0 0 12px;
			font-size: clamp(1.7rem, 3vw, 2.3rem);
			color: var(--verde-fuerte);
			text-align: center;
		}

		.subtitulo {
			margin: 0 0 24px;
			text-align: center;
			color: #3b4b46;
			line-height: 1.5;
		}

		form {
			display: flex;
			flex-direction: column;
			gap: 16px;
		}

		label {
			font-weight: 600;
			color: var(--texto);
		}

		input {
			width: 100%;
			padding: 14px 16px;
			border: 1px solid #cdd9d5;
			border-radius: 12px;
			font-size: 1rem;
			outline: none;
			transition: border-color 0.2s ease, box-shadow 0.2s ease;
		}

		input:focus {
			border-color: var(--verde);
			box-shadow: 0 0 0 4px rgba(13, 141, 108, 0.12);
		}

		button {
			width: 100%;
			padding: 14px 18px;
			border: none;
			border-radius: 12px;
			cursor: pointer;
			background: linear-gradient(135deg, var(--verde) 0%, var(--verde-fuerte) 100%);
			color: var(--blanco);
			font-size: 1rem;
			font-weight: 700;
			transition: transform 0.2s ease, opacity 0.2s ease;
		}

		button:hover {
			transform: translateY(-1px);
			opacity: 0.98;
		}

		.error {
			margin: 0 0 8px;
			padding: 10px 12px;
			border-radius: 10px;
			background: #fdeaea;
			border: 1px solid #f0b7b7;
			color: var(--rojo);
			font-size: 0.95rem;
		}
	</style>
</head>
<body>
	<main class="panel">
		<h1 class="titulo">Portal de tutorías</h1>
		<p class="subtitulo">Escribe el nombre de la tutora o instructora para entrar a su chat.</p>

		<?php if (!empty($error)): ?>
			<p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
		<?php endif; ?>

		<form method="post" action="portal_tutoras.php">
			<label for="nombre">Nombre</label>
			<input
				id="nombre"
				name="nombre"
				type="text"
				placeholder="Ejemplo: Camila"
				autocomplete="off"
				required
			>

			<button type="submit">Entrar al chat</button>
		</form>
	</main>
</body>
</html>
