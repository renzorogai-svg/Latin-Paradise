<?php
/*
 *  19/08/2026    desde mi PC
*/
$directorioFotos = __DIR__ . DIRECTORY_SEPARATOR . 'fotos';
$archivosFotos = glob($directorioFotos . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) ?: [];

sort($archivosFotos, SORT_NATURAL | SORT_FLAG_CASE);

$nombresPerfiles = [
	'Valentina',
	'Camila',
	'Sofía',
	'Luciana',
	'Antonella',
	'Ximena',
	'Catalina',
	'Luna',
	'Valeria',
];

function datosAleatorios(string $nombreArchivo): array
{
	$semilla = crc32($nombreArchivo);
	mt_srand($semilla);

	return [
		'edad' => mt_rand(20, 35),
		'peso' => number_format(mt_rand(500, 800) / 10, 1, ',', '.'),
		'talla' => mt_rand(150, 180),
	];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Aprenda espanol con nuestras chicas de Latin Paradise</title>
	<style>
		:root {
			--tinta: #1d2939;
			--muted: #667085;
			--crema: #fffaf5;
			--coral: #e76f51;
			--coral-suave: #fff0eb;
			--linea: #f1ded6;
			--blanco: #ffffff;
		}

		* { box-sizing: border-box; }

		body {
			margin: 0;
			color: var(--tinta);
			background: var(--crema);
			font-family: Georgia, 'Times New Roman', serif;
		}

		.cabecera {
			padding: 64px 24px 48px;
			text-align: center;
			background: linear-gradient(135deg, #fffaf5 0%, #ffe9df 100%);
			border-bottom: 1px solid var(--linea);
		}

		.marca {
			margin: 0 0 12px;
			color: var(--coral);
			font-family: 'Trebuchet MS', sans-serif;
			font-size: 0.78rem;
			font-weight: bold;
			letter-spacing: 0.18em;
			text-transform: uppercase;
		}

		h1 {
			margin: 0;
			font-size: clamp(2.3rem, 6vw, 4.8rem);
			font-weight: normal;
			line-height: 0.98;
		}

		.intro {
			max-width: 560px;
			margin: 20px auto 0;
			color: var(--muted);
			font-family: 'Trebuchet MS', sans-serif;
			font-size: 1rem;
			line-height: 1.6;
		}

		main {
			width: min(1180px, calc(100% - 40px));
			margin: 0 auto;
			padding: 44px 0 64px;
		}

		.resumen {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			margin-bottom: 22px;
			color: var(--muted);
			font-family: 'Trebuchet MS', sans-serif;
			font-size: 0.9rem;
		}

		.resumen strong { color: var(--tinta); }

		.galeria {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
			gap: 24px;
		}

		.tarjeta {
			overflow: hidden;
			background: var(--blanco);
			border: 1px solid var(--linea);
			border-radius: 8px;
			box-shadow: 0 12px 28px rgba(85, 48, 34, 0.07);
			animation: aparecer 0.55s ease both;
		}

		.foto {
			display: block;
			width: 100%;
			aspect-ratio: 4 / 5;
			object-fit: cover;
			background: var(--coral-suave);
		}

		.contenido { padding: 20px; }

		.nombre {
			margin: 0 0 16px;
			font-size: 1.3rem;
			font-weight: normal;
		}

		.datos {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 8px;
			margin: 0;
		}

		.dato {
			padding: 10px 6px;
			text-align: center;
			background: var(--coral-suave);
			border-radius: 5px;
		}

		.dato dt {
			margin-bottom: 5px;
			color: var(--muted);
			font-family: 'Trebuchet MS', sans-serif;
			font-size: 0.68rem;
			text-transform: uppercase;
		}

		.dato dd {
			margin: 0;
			font-family: 'Trebuchet MS', sans-serif;
			font-size: 0.92rem;
			font-weight: bold;
		}

		.vacio {
			padding: 48px;
			text-align: center;
			color: var(--muted);
			background: var(--blanco);
			border: 1px dashed var(--linea);
			border-radius: 8px;
			font-family: 'Trebuchet MS', sans-serif;
		}

		@keyframes aparecer {
			from { opacity: 0; transform: translateY(12px); }
			to { opacity: 1; transform: translateY(0); }
		}

		@media (max-width: 520px) {
			.cabecera { padding: 48px 20px 36px; }
			main { width: min(100% - 28px, 420px); padding-top: 30px; }
			.resumen { align-items: flex-start; flex-direction: column; }
			.galeria { gap: 18px; }
		}
	</style>
</head>
<body>
	<header class="cabecera">
		<p class="marca">Latin Paradise</p>
		<h1>Aprenda español con nuestras chicas de Latin Paradise</h1>
		<p class="intro">Una selección visual con detalles de cada integrante de nuestra colección.</p>
	</header>

	<main>
		<div class="resumen">
			<span><strong><?= count($archivosFotos) ?></strong> perfiles disponibles</span>
			<span>Datos de referencia</span>
		</div>

		<?php if ($archivosFotos): ?>
			<section class="galeria" aria-label="Galería de perfiles">
				<?php foreach ($archivosFotos as $indice => $rutaFoto): ?>
					<?php
					$nombreArchivo = basename($rutaFoto);
					$datos = datosAleatorios($nombreArchivo);
					$nombrePerfil = $nombresPerfiles[$indice] ?? 'Perfil ' . ($indice + 1);
					?>
					<article class="tarjeta" style="animation-delay: <?= $indice * 70 ?>ms">
						<a href="chat.php?foto=<?= rawurlencode($nombreArchivo) ?>&amp;nombre=<?= rawurlencode($nombrePerfil) ?>" aria-label="Hablar con <?= htmlspecialchars($nombrePerfil, ENT_QUOTES, 'UTF-8') ?>">
							<img class="foto" src="fotos/<?= rawurlencode($nombreArchivo) ?>" alt="<?= htmlspecialchars($nombrePerfil, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
						</a>
						<div class="contenido">
							<h2 class="nombre"><?= htmlspecialchars($nombrePerfil, ENT_QUOTES, 'UTF-8') ?></h2>
							<dl class="datos">
								<div class="dato">
									<dt>Edad</dt>
									<dd><?= $datos['edad'] ?> años</dd>
								</div>
								<div class="dato">
									<dt>Peso</dt>
									<dd><?= $datos['peso'] ?> kg</dd>
								</div>
								<div class="dato">
									<dt>Talla</dt>
									<dd><?= $datos['talla'] ?> cm</dd>
								</div>
							</dl>
						</div>
					</article>
				<?php endforeach; ?>
			</section>
		<?php else: ?>
			<p class="vacio">No se encontraron imágenes en la carpeta de fotos.</p>
		<?php endif; ?>
	</main>
</body>
</html>
