<?php
declare(strict_types=1);

function product_images(array $p): array { $a = json_decode($p['images'] ?? '[]', true); return is_array($a) ? $a : []; }
function product_image(array $p, int $i = 0): string { $a = product_images($p); return $a[$i] ?? ($a[0] ?? '/assets/img/placeholder.svg'); }
function product_url(array $p): string { return '/hali/' . $p['slug']; }
function product_size(array $p): string { return $p['shape'] === 'Yuvarlak' ? "Ø {$p['width_cm']} cm" : "{$p['width_cm']} × {$p['length_cm']} cm"; }
function product_area(array $p): float { return round(($p['width_cm'] * $p['length_cm']) / 10000, 2); }
function discount_pct(array $p): int { return ($p['old_price'] && $p['old_price'] > $p['price']) ? (int) round(100 - $p['price'] / $p['old_price'] * 100) : 0; }

function origins(): array { return rows("SELECT origin, COUNT(*) c FROM products WHERE status='active' GROUP BY origin ORDER BY c DESC, origin"); }
function filter_values(string $col): array
{
    $allowed = ['material', 'color', 'shape', 'age', 'origin'];
    if (!in_array($col, $allowed, true)) return [];
    return array_column(rows("SELECT DISTINCT $col v FROM products WHERE status='active' AND $col IS NOT NULL AND $col <> '' ORDER BY $col"), 'v');
}

function size_groups(): array
{
    return [
        'kucuk' => ['Küçük (≤ 2 m²)', 0, 2],
        'orta' => ['Orta (2 – 4 m²)', 2, 4],
        'salon' => ['Salon (4 – 7 m²)', 4, 7],
        'buyuk' => ['Büyük (7 m² +)', 7, 999],
    ];
}

function search_products(array $f, int $page = 1, int $per = 12): array
{
    $where = ["status = 'active'"];
    $p = [];
    if (!empty($f['q'])) {
        $where[] = '(title LIKE ? OR origin LIKE ? OR description LIKE ? OR color LIKE ? OR material LIKE ?)';
        $like = '%' . $f['q'] . '%';
        array_push($p, $like, $like, $like, $like, $like);
    }
    foreach (['origin', 'material', 'color', 'shape', 'age'] as $col) {
        if (!empty($f[$col])) {
            $vals = array_values(array_filter((array) $f[$col], 'is_string'));
            if ($vals) { $where[] = "$col IN (" . implode(',', array_fill(0, count($vals), '?')) . ')'; array_push($p, ...$vals); }
        }
    }
    if (!empty($f['size']) && isset(size_groups()[$f['size']])) {
        [, $min, $max] = size_groups()[$f['size']];
        $where[] = '(width_cm * length_cm) / 10000.0 > ? AND (width_cm * length_cm) / 10000.0 <= ?';
        array_push($p, $min, $max);
    }
    if (!empty($f['min_w'])) { $where[] = 'width_cm >= ?'; $p[] = (int) $f['min_w']; }
    if (!empty($f['max_w'])) { $where[] = 'width_cm <= ?'; $p[] = (int) $f['max_w']; }
    if (!empty($f['min_l'])) { $where[] = 'length_cm >= ?'; $p[] = (int) $f['min_l']; }
    if (!empty($f['max_l'])) { $where[] = 'length_cm <= ?'; $p[] = (int) $f['max_l']; }
    if (!empty($f['min_price'])) { $where[] = 'price >= ?'; $p[] = (float) $f['min_price']; }
    if (!empty($f['max_price'])) { $where[] = 'price <= ?'; $p[] = (float) $f['max_price']; }
    if (!empty($f['sale'])) $where[] = 'old_price > price';
    if (!empty($f['instock'])) $where[] = 'stock > 0';
    $order = match ($f['sort'] ?? '') {
        'price_asc' => 'price ASC', 'price_desc' => 'price DESC', 'size_desc' => '(width_cm*length_cm) DESC',
        'knot_desc' => 'knot_density DESC', 'popular' => 'views DESC', 'new' => 'created_at DESC', default => 'featured DESC, created_at DESC',
    };
    $w = implode(' AND ', $where);
    $total = (int) val("SELECT COUNT(*) FROM products WHERE $w", $p);
    $off = max(0, ($page - 1) * $per);
    $items = rows("SELECT * FROM products WHERE $w ORDER BY stock > 0 DESC, $order LIMIT $per OFFSET $off", $p);
    return ['items' => $items, 'total' => $total, 'pages' => (int) ceil($total / $per), 'page' => $page];
}

/* ---------- cart (session) ---------- */
function cart(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int { return array_sum(array_map(fn($i) => $i['qty'], cart())); }
function cart_add(int $pid, int $qty = 1): bool
{
    $p = row("SELECT id, stock FROM products WHERE id = ? AND status='active'", [$pid]);
    if (!$p || $p['stock'] < 1) return false;
    $cur = $_SESSION['cart']['p' . $pid]['qty'] ?? 0;
    $_SESSION['cart']['p' . $pid] = ['type' => 'product', 'id' => $pid, 'qty' => min((int) $p['stock'], $cur + max(1, $qty))];
    return true;
}
function cart_remove(string $key): void { unset($_SESSION['cart'][$key]); }
function cart_set_qty(string $key, int $qty): void
{
    if (!isset($_SESSION['cart'][$key])) return;
    if ($qty < 1) { cart_remove($key); return; }
    $it = $_SESSION['cart'][$key];
    if ($it['type'] === 'product') {
        $stock = (int) val('SELECT stock FROM products WHERE id = ?', [$it['id']]);
        $qty = min($qty, $stock);
    } else $qty = 1;
    $_SESSION['cart'][$key]['qty'] = $qty;
}
function cart_clear(): void { unset($_SESSION['cart'], $_SESSION['coupon']); }

/** Expand cart into priced lines. Custom offers (accepted quotes) are 'offer' lines. */
function cart_lines(): array
{
    $lines = [];
    foreach (cart() as $key => $it) {
        if ($it['type'] === 'product') {
            $p = row("SELECT * FROM products WHERE id = ? AND status='active'", [$it['id']]);
            if (!$p || $p['stock'] < 1) { cart_remove($key); continue; }
            $lines[] = ['key' => $key, 'product' => $p, 'product_id' => (int) $p['id'], 'title' => $p['title'], 'details' => product_size($p) . ' · ' . $p['origin'] . ' · ' . $p['material'],
                'image' => product_image($p), 'url' => product_url($p), 'qty' => min($it['qty'], (int) $p['stock']), 'max' => (int) $p['stock'], 'price' => (float) $p['price']];
        } elseif ($it['type'] === 'offer') {
            $r = row("SELECT * FROM custom_requests WHERE id = ? AND status = 'teklif_verildi'", [$it['id']]);
            if (!$r) { cart_remove($key); continue; }
            $lines[] = ['key' => $key, 'product' => null, 'product_id' => null, 'custom_request_id' => (int) $r['id'], 'title' => 'Özel Ölçü Halı – ' . $r['quality_name'],
                'details' => custom_size_text($r) . ' · Teklif No: ' . $r['ref'], 'image' => '/assets/img/custom.jpg', 'url' => '/teklif/' . $r['token'], 'qty' => 1, 'max' => 1, 'price' => (float) $r['offer_price']];
        }
    }
    return $lines;
}

function coupon_apply(string $code): ?array
{
    $c = row('SELECT * FROM coupons WHERE code = ? AND active = 1', [mb_strtoupper(trim($code))]);
    if ($c) $_SESSION['coupon'] = $c['code']; else unset($_SESSION['coupon']);
    return $c;
}

function cart_totals(array $lines): array
{
    $sub = array_sum(array_map(fn($l) => $l['price'] * $l['qty'], $lines));
    $disc = 0.0; $coupon = null;
    if (!empty($_SESSION['coupon'])) {
        $c = row('SELECT * FROM coupons WHERE code = ? AND active = 1', [$_SESSION['coupon']]);
        if ($c) { $coupon = $c['code']; $disc = round($sub * $c['percent'] / 100); }
    }
    $free = (float) setting('free_shipping_over', '0');
    $ship = ($sub == 0 || ($free > 0 && $sub - $disc >= $free)) ? 0.0 : (float) setting('shipping_fee', '0');
    return ['subtotal' => $sub, 'discount' => $disc, 'coupon' => $coupon, 'shipping' => $ship, 'total' => max(0, $sub - $disc + $ship)];
}

/* ---------- custom size pricing ---------- */
function custom_pricing(): array { $a = json_decode(setting('custom_pricing', '[]'), true); return is_array($a) && $a ? $a : default_custom_pricing(); }
function custom_quality(string $key): ?array { foreach (custom_pricing() as $q) if ($q['key'] === $key) return $q; return null; }
function custom_shapes(): array { return ['Dikdörtgen' => 0, 'Yolluk' => 0, 'Kare' => 0, 'Yuvarlak' => 15, 'Oval' => 15, 'Özel Kesim' => 25]; }
function custom_design_options(): array { return ['Katalogdaki desen' => 0, 'Renk uyarlaması' => 10, 'Tamamen özel tasarım' => 20]; }

function custom_estimate(string $qkey, int $w, int $l, string $shape, string $design): ?array
{
    $q = custom_quality($qkey);
    if (!$q || $w < 40 || $l < 40 || $w > 1000 || $l > 1500) return null;
    $area = ($shape === 'Yuvarlak') ? M_PI * pow($w / 200, 2) : ($w * $l) / 10000;
    $billable = max(1.0, $shape === 'Yuvarlak' ? ($w * $w) / 10000 : $area); // round rugs are woven from a square
    $base = $billable * $q['per_m2'];
    $shapePct = custom_shapes()[$shape] ?? 0;
    $designPct = custom_design_options()[$design] ?? 0;
    $total = $base * (1 + ($shapePct + $designPct) / 100);
    return ['area' => round($area, 2), 'billable' => round($billable, 2), 'per_m2' => $q['per_m2'], 'base' => round($base), 'shape_pct' => $shapePct,
        'design_pct' => $designPct, 'total' => round($total / 100) * 100, 'days' => $q['days'], 'quality' => $q['name']];
}
function custom_size_text(array $r): string { return $r['shape'] === 'Yuvarlak' ? "Ø {$r['width_cm']} cm" : "{$r['width_cm']} × {$r['length_cm']} cm ({$r['shape']})"; }

/* ---------- orders ---------- */
function create_order(array $c, array $lines, array $totals, string $method): array
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        foreach ($lines as $l) {
            if ($l['product_id']) {
                $st = q('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?', [$l['qty'], $l['product_id'], $l['qty']]);
                if ($st->rowCount() === 0) throw new RuntimeException('Sepetinizdeki "' . $l['title'] . '" az önce satıldı.');
            }
        }
        $no = 'IH' . date('ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $customId = null;
        foreach ($lines as $l) if (!empty($l['custom_request_id'])) $customId = $l['custom_request_id'];
        $id = insert('orders', [
            'order_no' => $no, 'status' => 'odeme_bekleniyor', 'payment_method' => $method, 'payment_status' => 'beklemede',
            'customer_name' => $c['name'], 'email' => $c['email'], 'phone' => $c['phone'], 'city' => $c['city'], 'district' => $c['district'],
            'address' => $c['address'], 'postal_code' => $c['postal_code'], 'invoice_type' => $c['invoice_type'], 'tc_no' => $c['tc_no'],
            'company' => $c['company'], 'tax_office' => $c['tax_office'], 'tax_no' => $c['tax_no'], 'note' => $c['note'],
            'subtotal' => $totals['subtotal'], 'discount' => $totals['discount'], 'coupon' => $totals['coupon'], 'shipping' => $totals['shipping'],
            'total' => $totals['total'], 'custom_request_id' => $customId, 'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach ($lines as $l) insert('order_items', ['order_id' => $id, 'product_id' => $l['product_id'], 'title' => $l['title'], 'details' => $l['details'], 'qty' => $l['qty'], 'price' => $l['price']]);
        if ($customId) q("UPDATE custom_requests SET status = 'onaylandi', order_id = ?, updated_at = ? WHERE id = ?", [$id, now(), $customId]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    return row('SELECT * FROM orders WHERE id = ?', [$id]);
}

function restock_order(int $orderId): void
{
    foreach (rows('SELECT product_id, qty FROM order_items WHERE order_id = ? AND product_id IS NOT NULL', [$orderId]) as $it)
        q('UPDATE products SET stock = stock + ? WHERE id = ?', [$it['qty'], $it['product_id']]);
}

function order_summary_text(array $o): string
{
    $items = rows('SELECT * FROM order_items WHERE order_id = ?', [$o['id']]);
    $t = "Sipariş No: {$o['order_no']}\nMüşteri: {$o['customer_name']} ({$o['phone']}, {$o['email']})\n\n";
    foreach ($items as $i) $t .= "- {$i['title']} ({$i['details']}) x{$i['qty']}: " . money($i['price'] * $i['qty']) . "\n";
    $t .= "\nToplam: " . money($o['total']) . "\nÖdeme: " . payment_label($o['payment_method']) . "\n";
    return $t;
}
function payment_label(?string $m): string { return ['kart' => 'Kredi / Banka Kartı', 'havale' => 'Havale / EFT', 'magaza' => 'Mağazada Ödeme'][$m] ?? (string) $m; }

function favorites(): array { return $_SESSION['fav'] ?? []; }

function origin_intro(string $o): string
{
    return [
        'Tebriz' => 'Tebriz, İran\'ın kuzeybatısında yüzyıllardır halıcılığın merkezi olan şehirdir. Türk düğümü ile dokunan Tebriz halıları keskin desen hatları, madalyon ve "mahi" (balık) motifleriyle tanınır.',
        'Kaşan' => 'Kaşan halıları, derin kırmızı zeminleri ve lacivert madalyonlarıyla klasik İran halısının simgesidir. Yoğun yün kullanımı sayesinde uzun ömürlüdür.',
        'İsfahan' => 'İsfahan halıları ipek çözgü üzerine çok ince düğümlerle dokunur; Seyrafian gibi ünlü atölyelerin imzalı eserleri koleksiyon değeri taşır.',
        'Kum' => 'Kum (Qom) halıları genellikle saf ipekten dokunur. Işıkla renk değiştiren parlak yüzeyi ve olağanüstü düğüm yoğunluğuyla en değerli İran halıları arasındadır.',
        'Nain' => 'Nain halıları krem ve lacivert tonlarındaki zarif desenleriyle bilinir. "La" çözgü ipliğinin kat sayısıdır; 9 La en ince kalitedir.',
        'Heriz' => 'Heriz halıları büyük geometrik madalyonları ve neredeyse ölümsüz dayanıklılığıyla yoğun kullanılan salonlar için idealdir.',
        'Bicar' => '"İran\'ın demir halısı" Bicar, sıkıştırılmış atkı tekniği sayesinde son derece sert ve dayanıklıdır.',
        'Kirman' => 'Kirman halıları pastel renk paletleri ve çiçekli bordürleriyle Avrupa saraylarında da tercih edilmiş zarif parçalardır.',
        'Meşhed' => 'Meşhed halıları Horasan bölgesinin geleneksel bordo-lacivert renk düzeni ve büyük ebatlarıyla bilinir.',
        'Şiraz' => 'Gabbeh, Kaşkay göçerlerinin doğal boyalı, kalın havlı ve sade desenli halısıdır; modern iç mekânlarla mükemmel uyum sağlar.',
        'Ardebil' => 'Kilimler havsız düz dokuma tekniğiyle üretilir; hafif, iki yüzlü ve geometrik desenleriyle her mekâna renk katar.',
    ][$o] ?? "Orijinal el dokuma $o halıları.";
}
