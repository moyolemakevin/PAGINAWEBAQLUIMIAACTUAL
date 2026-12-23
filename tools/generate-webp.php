<?php
// Genera las versiones WebP que falten para todas las imagenes del sitio.
// Uso: php tools/generate-webp.php [carpeta de imagenes]

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/classes/ImageOptimizer.php';

$baseDir = rtrim($argv[1] ?? (dirname(__DIR__) . '/assets/images'), '/\\');
if (!is_dir($baseDir)) {
    fwrite(STDERR, "No existe la carpeta: {$baseDir}\n");
    exit(1);
}

$lock = fopen(sys_get_temp_dir() . '/moyo-webp.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    exit(0);
}

$counts = array_fill_keys([ImageOptimizer::CREATED, ImageOptimizer::UP_TO_DATE, ImageOptimizer::DISCARDED, ImageOptimizer::FAILED], 0);
$before = 0;
$after = 0;

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($baseDir, FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
    $path = $file->getPathname();
    if (!preg_match('/\.(jpe?g|png)$/i', $path)) {
        continue;
    }

    $result = ImageOptimizer::createWebpVersion($path);
    $counts[$result]++;

    if ($result === ImageOptimizer::CREATED) {
        $before += filesize($path);
        $after += filesize($path . '.webp');
    } elseif ($result === ImageOptimizer::FAILED) {
        fwrite(STDERR, "No se pudo convertir: {$path}\n");
    }
}

printf(
    "WebP creados: %d | ya al dia: %d | descartados (no achicaban): %d | errores: %d\n",
    $counts[ImageOptimizer::CREATED], $counts[ImageOptimizer::UP_TO_DATE],
    $counts[ImageOptimizer::DISCARDED], $counts[ImageOptimizer::FAILED]
);
if ($before > 0) {
    printf("Peso de esas imagenes: %.1f MB -> %.1f MB (%.0f%% menos)\n", $before / 1048576, $after / 1048576, 100 - $after * 100 / $before);
}
