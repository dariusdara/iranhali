<?php
declare(strict_types=1);

function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base_url(): string
{
    $cfg = $GLOBALS['config']['base_url'] ?? '';
    if ($cfg) return rtrim($cfg, '/');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host;
}
function url(string $path = '/'): string { return $path; }
function abs_url(string $path = '/'): string { return base_url() . $path; }

function redirect(string $to): never { header('Location: ' . $to, true, 303); exit; }

function setting(string $k, $default = '')
{
    static $cache = null;
    if ($cache === null) { $cache = []; foreach (rows('SELECT k, v FROM settings') as $r) $cache[$r['k']] = $r['v']; }
    return $cache[$k] ?? $default;
}
function set_setting(string $k, string $v): void { q('INSERT INTO settings (k, v) VALUES (?, ?) ON CONFLICT(k) DO UPDATE SET v = excluded.v', [$k, $v]); }

function money($n): string { return number_format((float) $n, 0, ',', '.') . "\u{00A0}₺"; }
function now(): string { return date('Y-m-d H:i:s'); }
function tr_date(?string $d, bool $time = true): string
{
    if (!$d) return '';
    $ts = strtotime($d);
    $m = ['', 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    return date('j', $ts) . ' ' . $m[(int) date('n', $ts)] . ' ' . date('Y', $ts) . ($time ? ' ' . date('H:i', $ts) : '');
}

function slugify(string $s): string
{
    $s = strtr($s, ['ş' => 's', 'Ş' => 's', 'ı' => 'i', 'İ' => 'i', 'ğ' => 'g', 'Ğ' => 'g', 'ü' => 'u', 'Ü' => 'u', 'ö' => 'o', 'Ö' => 'o', 'ç' => 'c', 'Ç' => 'c', '×' => 'x']);
    $s = strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-') ?: 'urun';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(419);
        render('error', ['title' => 'Oturum süresi doldu', 'message' => 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.']);
        exit;
    }
}

function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function flashes(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

function old(string $k, $default = '') { return $_SESSION['old'][$k] ?? $default; }
function keep_old(): void { $_SESSION['old'] = array_map(fn($v) => is_string($v) ? $v : '', $_POST); }
function clear_old(): void { unset($_SESSION['old']); }

function post(string $k, int $max = 2000): string
{
    $v = $_POST[$k] ?? '';
    if (!is_string($v)) return '';
    return mb_substr(trim($v), 0, $max);
}
function get(string $k, int $max = 200): string
{
    $v = $_GET[$k] ?? '';
    if (!is_string($v)) return '';
    return mb_substr(trim($v), 0, $max);
}

function valid_email(string $e): bool { return (bool) filter_var($e, FILTER_VALIDATE_EMAIL); }
function valid_phone(string $p): bool { return strlen(preg_replace('/\D/', '', $p)) >= 10; }

/** Simple per-session throttle for public forms */
function throttle(string $key, int $seconds = 20): bool
{
    $last = $_SESSION['throttle'][$key] ?? 0;
    if (time() - $last < $seconds) return false;
    $_SESSION['throttle'][$key] = time();
    return true;
}
/** Honeypot: bots fill the hidden "website" field */
function is_bot(): bool { return !empty($_POST['website']); }

function ref_code(string $prefix): string { return $prefix . '-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)); }

function render(string $view, array $data = [], string $layout = 'layout'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require APP . "/views/$view.php";
    $content = ob_get_clean();
    if ($layout) require APP . "/views/$layout.php"; else echo $content;
}
function partial(string $view, array $data = []): void { extract($data, EXTR_SKIP); require APP . "/views/$view.php"; }

function json_out($data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function wa_link(string $text = ''): string
{
    $n = preg_replace('/\D/', '', setting('whatsapp'));
    return 'https://wa.me/' . $n . ($text ? '?text=' . rawurlencode($text) : '');
}

function notify(string $subject, string $body): void
{
    $to = setting('notify_email') ?: '';
    if (!$to || !function_exists('mail')) { log_event("notify: $subject"); return; }
    send_mail($to, $subject, $body);
}
function send_mail(string $to, string $subject, string $body): void
{
    if (!valid_email($to)) return;
    $from = setting('email', 'info@iranhali.com');
    $headers = "From: " . setting('site_name') . " <$from>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    try { @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers); } catch (Throwable $e) { log_event('mail error: ' . $e->getMessage()); }
}
function log_event(string $msg): void { @file_put_contents(DATA . '/logs/events.log', '[' . now() . "] $msg\n", FILE_APPEND); }

function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if (!is_admin()) redirect('/yonetim/giris'); }

function status_label(string $s): string
{
    return [
        'yeni' => 'Yeni', 'inceleniyor' => 'İnceleniyor', 'teklif_verildi' => 'Teklif Verildi', 'onaylandi' => 'Onaylandı',
        'uretimde' => 'Üretimde', 'tamamlandi' => 'Tamamlandı', 'iptal' => 'İptal', 'randevu' => 'Randevu Verildi', 'okundu' => 'Okundu', 'yanitlandi' => 'Yanıtlandı',
        'odeme_bekleniyor' => 'Ödeme Bekleniyor', 'odendi' => 'Ödendi', 'hazirlaniyor' => 'Hazırlanıyor', 'kargoda' => 'Kargoda',
        'teslim_edildi' => 'Teslim Edildi', 'iade' => 'İade', 'beklemede' => 'Beklemede', 'basarisiz' => 'Başarısız',
    ][$s] ?? ucfirst($s);
}
function order_statuses(): array { return ['odeme_bekleniyor', 'odendi', 'hazirlaniyor', 'kargoda', 'teslim_edildi', 'iptal', 'iade']; }

function seo(array $o = []): array
{
    return array_merge([
        'title' => setting('site_name') . ' | ' . setting('tagline'),
        'description' => 'Tebriz, Kaşan, İsfahan, Kum ve Nain başta olmak üzere orijinal el dokuma İran halıları. Özel ölçü halı siparişi, iç mimari danışmanlık, sertifikalı ve sigortalı gönderim.',
        'image' => '/assets/img/og.jpg',
        'canonical' => strtok($_SERVER['REQUEST_URI'] ?? '/', '?'),
        'type' => 'website',
        'jsonld' => null,
        'noindex' => false,
    ], $o);
}

function tr_cities(): array
{
    return ['Adana','Adıyaman','Afyonkarahisar','Ağrı','Aksaray','Amasya','Ankara','Antalya','Ardahan','Artvin','Aydın','Balıkesir','Bartın','Batman','Bayburt','Bilecik','Bingöl','Bitlis','Bolu','Burdur','Bursa','Çanakkale','Çankırı','Çorum','Denizli','Diyarbakır','Düzce','Edirne','Elazığ','Erzincan','Erzurum','Eskişehir','Gaziantep','Giresun','Gümüşhane','Hakkari','Hatay','Iğdır','Isparta','İstanbul','İzmir','Kahramanmaraş','Karabük','Karaman','Kars','Kastamonu','Kayseri','Kilis','Kırıkkale','Kırklareli','Kırşehir','Kocaeli','Konya','Kütahya','Malatya','Manisa','Mardin','Mersin','Muğla','Muş','Nevşehir','Niğde','Ordu','Osmaniye','Rize','Sakarya','Samsun','Şanlıurfa','Siirt','Sinop','Şırnak','Sivas','Tekirdağ','Tokat','Trabzon','Tunceli','Uşak','Van','Yalova','Yozgat','Zonguldak'];
}
function err(array $errors, string $k): string { return isset($errors[$k]) ? '<span class="err">' . e($errors[$k]) . '</span>' : ''; }
function ferr(array $errors, string $k): string { return isset($errors[$k]) ? ' has-err' : ''; }
