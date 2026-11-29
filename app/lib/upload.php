<?php
declare(strict_types=1);

/**
 * Normalise $_FILES[$field] (single or multiple) into a list.
 */
function uploaded_files(string $field): array
{
    if (empty($_FILES[$field])) return [];
    $f = $_FILES[$field];
    if (!is_array($f['name'])) return [$f];
    $out = [];
    foreach ($f['name'] as $i => $n) $out[] = ['name' => $n, 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
    return $out;
}

/**
 * Save customer uploads privately (outside web root). Images are re-encoded (strips metadata/payloads).
 * Returns [savedRelativePaths, errors].
 */
function save_customer_photos(string $field, string $folder, int $max = 8): array
{
    $saved = []; $errors = [];
    $files = array_values(array_filter(uploaded_files($field), fn($f) => $f['error'] !== UPLOAD_ERR_NO_FILE));
    if (count($files) > $max) { $errors[] = "En fazla $max dosya yükleyebilirsiniz."; $files = array_slice($files, 0, $max); }
    $dir = DATA . '/uploads/' . $folder . '/' . date('Y-m');
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    foreach ($files as $f) {
        $name = mb_substr(basename((string) $f['name']), 0, 80);
        if ($f['error'] !== UPLOAD_ERR_OK) { $errors[] = "$name yüklenemedi (dosya çok büyük olabilir)."; continue; }
        if ($f['size'] > 15 * 1024 * 1024) { $errors[] = "$name 15 MB sınırını aşıyor."; continue; }
        $kind = sniff_file($f['tmp_name']);
        if (!$kind) { $errors[] = "$name desteklenmeyen bir dosya türü. JPG, PNG, WEBP, HEIC veya PDF yükleyin."; continue; }
        $base = bin2hex(random_bytes(8));
        if (in_array($kind, ['jpg', 'png', 'webp'], true)) {
            $dest = "$dir/$base.jpg";
            if (!reencode_image($f['tmp_name'], $dest, 2400)) { $errors[] = "$name okunamadı."; continue; }
        } else {
            $dest = "$dir/$base.$kind";
            if (!move_uploaded_file($f['tmp_name'], $dest) && !rename($f['tmp_name'], $dest)) { $errors[] = "$name kaydedilemedi."; continue; }
        }
        $saved[] = ['path' => substr($dest, strlen(DATA . '/uploads/')), 'name' => $name];
    }
    return [$saved, $errors];
}

/** Admin product photos: public, re-encoded JPG under /uploads/products */
function save_product_images(string $field): array
{
    $saved = [];
    $dir = ROOT . '/uploads/products';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    foreach (uploaded_files($field) as $f) {
        if ($f['error'] !== UPLOAD_ERR_OK) continue;
        $kind = sniff_file($f['tmp_name']);
        if (!in_array($kind, ['jpg', 'png', 'webp'], true)) continue;
        $name = date('ymd') . '-' . bin2hex(random_bytes(6)) . '.jpg';
        if (reencode_image($f['tmp_name'], "$dir/$name", 1800)) $saved[] = '/uploads/products/' . $name;
    }
    return $saved;
}

function sniff_file(string $path): ?string
{
    $h = @file_get_contents($path, false, null, 0, 16);
    if ($h === false || strlen($h) < 12) return null;
    if (str_starts_with($h, "\xFF\xD8\xFF")) return 'jpg';
    if (str_starts_with($h, "\x89PNG")) return 'png';
    if (str_starts_with($h, 'RIFF') && substr($h, 8, 4) === 'WEBP') return 'webp';
    if (substr($h, 4, 4) === 'ftyp' && preg_match('/^(heic|heix|mif1|msf1|heif)/', substr($h, 8, 4))) return 'heic';
    if (str_starts_with($h, '%PDF')) return 'pdf';
    return null;
}

function reencode_image(string $src, string $dest, int $maxSide): bool
{
    if (!function_exists('imagecreatefromstring')) return @copy($src, $dest);
    $data = @file_get_contents($src);
    $im = $data ? @imagecreatefromstring($data) : false;
    if (!$im) return false;
    // respect EXIF orientation for phone photos
    if (function_exists('exif_read_data')) {
        $exif = @exif_read_data($src);
        $o = $exif['Orientation'] ?? 1;
        if ($o == 3) $im = imagerotate($im, 180, 0); elseif ($o == 6) $im = imagerotate($im, -90, 0); elseif ($o == 8) $im = imagerotate($im, 90, 0);
    }
    $w = imagesx($im); $h = imagesy($im);
    $scale = min(1, $maxSide / max($w, $h));
    $nw = (int) round($w * $scale); $nh = (int) round($h * $scale);
    $out = imagecreatetruecolor($nw, $nh);
    imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
    imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
    $ok = imagejpeg($out, $dest, 85);
    imagedestroy($im); imagedestroy($out);
    return $ok;
}

function photos_of(array $r): array { $a = json_decode($r['photos'] ?? '[]', true); return is_array($a) ? $a : []; }
