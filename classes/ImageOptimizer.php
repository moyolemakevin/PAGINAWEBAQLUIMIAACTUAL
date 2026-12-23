<?php
// Crea foto.jpg.webp junto a cada imagen subida; nginx la sirve a los navegadores que aceptan WebP.
// El archivo original nunca se modifica.
class ImageOptimizer {
    const CREATED = 'creado';
    const UP_TO_DATE = 'al_dia';
    const DISCARDED = 'descartado';
    const FAILED = 'error';

    const MAX_PIXELS = 40000000;

    public static function maxDimensionFor($path) {
        return preg_match('#[/\\\\](settings|team)[/\\\\]#', $path) ? 1600 : 1200;
    }

    public static function createWebpVersion($path, $maxDim = null, $quality = 78) {
        if (!function_exists('imagewebp') || !preg_match('/\.(jpe?g|png)$/i', $path) || !is_file($path)) {
            return self::FAILED;
        }

        $target = $path . '.webp';
        $skipMarker = $target . '.skip';
        $sourceTime = filemtime($path);
        if ((is_file($target) && filemtime($target) >= $sourceTime)
            || (is_file($skipMarker) && filemtime($skipMarker) >= $sourceTime)) {
            return self::UP_TO_DATE;
        }

        $info = @getimagesize($path);
        if (!$info || $info[0] * $info[1] > self::MAX_PIXELS) {
            return self::FAILED;
        }

        if (self::memoryLimitBytes() < 512 * 1048576) {
            @ini_set('memory_limit', '512M');
        }

        $img = self::load($path, $info[2]);
        if (!$img) {
            return self::FAILED;
        }

        $img = self::resizeToFit($img, $maxDim ?? self::maxDimensionFor($path));
        imagealphablending($img, false);
        imagesavealpha($img, true);

        $tmp = $target . '.tmp';
        $ok = imagewebp($img, $tmp, $quality);
        imagedestroy($img);

        if (!$ok || !is_file($tmp)) {
            @unlink($tmp);
            return self::FAILED;
        }

        if (filesize($tmp) >= filesize($path)) {
            unlink($tmp);
            touch($skipMarker);
            @unlink($target);
            return self::DISCARDED;
        }

        rename($tmp, $target);
        @chmod($target, 0664);
        @unlink($skipMarker);
        return self::CREATED;
    }

    private static function load($path, $type) {
        switch ($type) {
            case IMAGETYPE_JPEG:
                $img = @imagecreatefromjpeg($path);
                return $img ? self::applyExifOrientation($img, $path) : false;
            case IMAGETYPE_PNG:
                $img = @imagecreatefrompng($path);
                if ($img && !imageistruecolor($img)) {
                    imagepalettetotruecolor($img);
                }
                return $img;
            default:
                return false;
        }
    }

    private static function applyExifOrientation($img, $path) {
        if (!function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data($path);
        switch ((int) ($exif['Orientation'] ?? 1)) {
            case 2: imageflip($img, IMG_FLIP_HORIZONTAL); return $img;
            case 3: return self::rotate($img, 180);
            case 4: imageflip($img, IMG_FLIP_VERTICAL); return $img;
            case 5: imageflip($img, IMG_FLIP_VERTICAL); return self::rotate($img, -90);
            case 6: return self::rotate($img, -90);
            case 7: imageflip($img, IMG_FLIP_VERTICAL); return self::rotate($img, 90);
            case 8: return self::rotate($img, 90);
            default: return $img;
        }
    }

    private static function rotate($img, $angle) {
        $rotated = imagerotate($img, $angle, 0);
        if (!$rotated) {
            return $img;
        }
        imagedestroy($img);
        return $rotated;
    }

    private static function resizeToFit($img, $maxDim) {
        $w = imagesx($img);
        $h = imagesy($img);
        if ($w <= $maxDim && $h <= $maxDim) {
            return $img;
        }
        $scale = $maxDim / max($w, $h);
        $newW = max(1, (int) round($w * $scale));
        $newH = max(1, (int) round($h * $scale));
        $dst = imagecreatetruecolor($newW, $newH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $newW, $newH, $w, $h);
        imagedestroy($img);
        return $dst;
    }

    private static function memoryLimitBytes() {
        $limit = trim((string) ini_get('memory_limit'));
        if ($limit === '' || $limit === '-1') {
            return PHP_INT_MAX;
        }
        $value = (int) $limit;
        switch (strtolower(substr($limit, -1))) {
            case 'g': return $value * 1073741824;
            case 'm': return $value * 1048576;
            case 'k': return $value * 1024;
            default: return $value;
        }
    }
}
