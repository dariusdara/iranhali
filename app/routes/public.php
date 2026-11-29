<?php
declare(strict_types=1);

/* ---------------- Home & catalogue ---------------- */
route('GET', '/', function () {
    $featured = rows("SELECT * FROM products WHERE status='active' AND featured=1 AND stock>0 ORDER BY created_at DESC LIMIT 8");
    $need = (4 - count($featured) % 4) % 4;
    if ($need) $featured = array_merge($featured, rows("SELECT * FROM products WHERE status='active' AND featured=0 AND stock>0 ORDER BY created_at ASC LIMIT $need"));
    $used = array_map(fn($r) => (int) $r['id'], $featured) ?: [0];
    $newest = rows("SELECT * FROM products WHERE status='active' AND stock>0 AND id NOT IN (" . implode(',', $used) . ") ORDER BY created_at DESC LIMIT 4");
    $org = rows("SELECT origin, COUNT(*) c, MIN(price) min_price, (SELECT images FROM products p2 WHERE p2.origin=p.origin AND p2.status='active' ORDER BY featured DESC LIMIT 1) images FROM products p WHERE status='active' GROUP BY origin ORDER BY c DESC LIMIT 8");
    render('home', ['featured' => $featured, 'newest' => $newest, 'originCards' => $org, 'seo' => seo([
        'jsonld' => ['@context' => 'https://schema.org', '@type' => 'Store', 'name' => setting('site_name'), 'url' => abs_url('/'), 'telephone' => setting('phone'), 'address' => setting('address'), 'image' => abs_url('/assets/img/og.jpg')],
    ])]);
});

$catalog = function (?string $origin = null) {
    $f = [
        'q' => get('q'), 'origin' => $_GET['origin'] ?? [], 'material' => $_GET['material'] ?? [], 'color' => $_GET['color'] ?? [],
        'shape' => $_GET['shape'] ?? [], 'age' => $_GET['age'] ?? [], 'size' => get('size'), 'min_price' => get('min_price'), 'max_price' => get('max_price'),
        'min_w' => get('min_w'), 'max_w' => get('max_w'), 'min_l' => get('min_l'), 'max_l' => get('max_l'), 'sale' => get('sale'), 'sort' => get('sort'),
    ];
    $originRow = null;
    if ($origin) {
        foreach (origins() as $o) if (slugify($o['origin']) === $origin) $originRow = $o;
        if (!$originRow) { http_response_code(404); render('error', ['title' => 'Koleksiyon bulunamadı', 'message' => 'Bu koleksiyon artık mevcut değil.']); return; }
        $f['origin'] = [$originRow['origin']];
    }
    $page = max(1, (int) get('sayfa'));
    $res = search_products($f, $page, 12);
    $title = $originRow ? $originRow['origin'] . ' Halıları' : ($f['q'] ? '"' . $f['q'] . '" için sonuçlar' : 'Tüm İran Halıları');
    render('catalog', ['f' => $f, 'res' => $res, 'title' => $title, 'originRow' => $originRow, 'seo' => seo([
        'title' => $title . ' | ' . setting('site_name'),
        'description' => $originRow ? "Orijinal el dokuma {$originRow['origin']} halıları: ölçü, düğüm yoğunluğu ve malzeme bilgileriyle. Sertifikalı, sigortalı gönderim." : seo()['description'],
        'noindex' => (bool) $f['q'],
    ])]);
};
route('GET', '/halilar', fn() => $catalog());
route('GET', '/koleksiyon/{origin}', fn($origin) => $catalog($origin));

route('GET', '/hali/{slug}', function ($slug) {
    $p = row("SELECT * FROM products WHERE slug = ? AND status <> 'deleted'", [$slug]);
    if (!$p || ($p['status'] !== 'active' && !is_admin())) { http_response_code(404); render('error', ['title' => 'Halı bulunamadı', 'message' => 'Bu halı satılmış veya kaldırılmış olabilir.']); return; }
    q('UPDATE products SET views = views + 1 WHERE id = ?', [$p['id']]);
    $similar = rows("SELECT * FROM products WHERE status='active' AND id <> ? AND stock > 0 ORDER BY (origin = ?) DESC, ABS(price - ?) ASC LIMIT 4", [$p['id'], $p['origin'], $p['price']]);
    $imgs = array_map('abs_url', product_images($p));
    render('product', ['p' => $p, 'similar' => $similar, 'seo' => seo([
        'title' => $p['title'] . ' ' . product_size($p) . ' | ' . setting('site_name'),
        'description' => mb_substr(strip_tags($p['description']), 0, 155),
        'image' => product_image($p), 'type' => 'product',
        'jsonld' => [
            '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['title'], 'image' => $imgs, 'sku' => 'IH-' . $p['id'],
            'description' => strip_tags($p['description']), 'material' => $p['material'], 'brand' => ['@type' => 'Brand', 'name' => setting('site_name')],
            'offers' => ['@type' => 'Offer', 'priceCurrency' => 'TRY', 'price' => (string) $p['price'], 'url' => abs_url(product_url($p)),
                'availability' => $p['stock'] > 0 ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut', 'itemCondition' => 'https://schema.org/NewCondition'],
        ],
    ])]);
});

/* ---------------- Favourites ---------------- */
route('POST', '/favori', function () {
    csrf_check();
    $id = (int) post('id');
    $fav = favorites();
    if (in_array($id, $fav, true)) $fav = array_values(array_diff($fav, [$id])); else $fav[] = $id;
    $_SESSION['fav'] = $fav;
    if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') json_out(['ok' => true, 'fav' => in_array($id, $fav, true), 'count' => count($fav)]);
    redirect($_SERVER['HTTP_REFERER'] ?? '/favoriler');
});
route('GET', '/favoriler', function () {
    $ids = favorites();
    $items = $ids ? rows('SELECT * FROM products WHERE id IN (' . implode(',', array_map('intval', $ids)) . ") AND status='active'") : [];
    render('favorites', ['items' => $items, 'seo' => seo(['title' => 'Favorilerim | ' . setting('site_name'), 'noindex' => true])]);
});

/* ---------------- Cart ---------------- */
route('POST', '/sepet/ekle', function () {
    csrf_check();
    $ok = cart_add((int) post('id'), max(1, (int) post('qty') ?: 1));
    if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') json_out(['ok' => $ok, 'count' => cart_count(), 'message' => $ok ? 'Halı sepetinize eklendi.' : 'Bu ürün stokta yok.']);
    flash($ok ? 'success' : 'error', $ok ? 'Halı sepetinize eklendi.' : 'Bu ürün artık stokta yok.');
    redirect(post('buy_now') ? '/odeme' : '/sepet');
});
route('GET', '/sepet', function () {
    $lines = cart_lines();
    render('cart', ['lines' => $lines, 't' => cart_totals($lines), 'seo' => seo(['title' => 'Sepetim | ' . setting('site_name'), 'noindex' => true])]);
});
route('POST', '/sepet/guncelle', function () {
    csrf_check();
    foreach ((array) ($_POST['qty'] ?? []) as $k => $q) if (is_string($k)) cart_set_qty($k, (int) $q);
    if (isset($_POST['remove']) && is_string($_POST['remove'])) cart_remove($_POST['remove']);
    redirect('/sepet');
});
route('POST', '/sepet/kupon', function () {
    csrf_check();
    $code = post('coupon', 40);
    $back = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH);
    $back = in_array($back, ['/sepet', '/odeme'], true) ? $back : '/sepet';
    if ($code === '') { unset($_SESSION['coupon']); flash('info', 'Kupon kaldırıldı.'); redirect($back); }
    $c = coupon_apply($code);
    flash($c ? 'success' : 'error', $c ? "{$c['code']} kuponu uygulandı (%" . (float) $c['percent'] . ' indirim).' : 'Kupon kodu geçersiz.');
    redirect($back);
});

/* ---------------- Checkout ---------------- */
route('GET', '/odeme', function () {
    $lines = cart_lines();
    if (!$lines) { flash('info', 'Sepetiniz boş.'); redirect('/sepet'); }
    render('checkout', ['lines' => $lines, 't' => cart_totals($lines), 'errors' => [], 'seo' => seo(['title' => 'Ödeme | ' . setting('site_name'), 'noindex' => true])]);
});
route('POST', '/odeme', function () {
    csrf_check();
    $lines = cart_lines();
    if (!$lines) redirect('/sepet');
    $c = [];
    foreach (['name', 'email', 'phone', 'city', 'district', 'address', 'postal_code', 'invoice_type', 'tc_no', 'company', 'tax_office', 'tax_no', 'note'] as $k) $c[$k] = post($k, $k === 'address' || $k === 'note' ? 1000 : 150);
    $method = post('payment');
    $errors = [];
    if (mb_strlen($c['name']) < 3) $errors['name'] = 'Ad soyad giriniz.';
    if (!valid_email($c['email'])) $errors['email'] = 'Geçerli bir e-posta adresi giriniz.';
    if (!valid_phone($c['phone'])) $errors['phone'] = 'Geçerli bir telefon numarası giriniz.';
    if ($c['city'] === '') $errors['city'] = 'İl seçiniz.';
    if ($c['district'] === '') $errors['district'] = 'İlçe giriniz.';
    if (mb_strlen($c['address']) < 10) $errors['address'] = 'Açık adresinizi giriniz.';
    if ($c['invoice_type'] === 'kurumsal' && ($c['company'] === '' || $c['tax_no'] === '')) $errors['company'] = 'Kurumsal fatura için firma unvanı ve vergi numarası gereklidir.';
    if (!in_array($method, ['kart', 'havale', 'magaza'], true)) $errors['payment'] = 'Ödeme yöntemi seçiniz.';
    if ($method === 'kart' && setting('payment_test_mode') !== '1') $errors['payment'] = 'Kartla ödeme henüz aktif değil. Lütfen havale/EFT seçiniz.';
    if (empty($_POST['agree_terms'])) $errors['agree_terms'] = 'Ön bilgilendirme formu ve mesafeli satış sözleşmesini onaylamanız gerekir.';
    if (empty($_POST['agree_kvkk'])) $errors['agree_kvkk'] = 'KVKK aydınlatma metnini okuduğunuzu onaylayınız.';
    $t = cart_totals($lines);
    if ($errors) { keep_old(); render('checkout', ['lines' => $lines, 't' => $t, 'errors' => $errors, 'seo' => seo(['title' => 'Ödeme', 'noindex' => true])]); return; }
    try {
        $o = create_order($c, $lines, $t, $method);
    } catch (RuntimeException $e) {
        flash('error', $e->getMessage()); redirect('/sepet');
    }
    clear_old();
    cart_clear();
    $_SESSION['my_orders'][] = $o['order_no'];
    if ($method === 'kart') redirect('/odeme/kart/' . $o['order_no']);
    notify('Yeni sipariş: ' . $o['order_no'], order_summary_text($o));
    send_mail($o['email'], 'Siparişiniz alındı – ' . $o['order_no'], "Merhaba {$o['customer_name']},\n\nSiparişiniz alınmıştır.\n\n" . order_summary_text($o) . ($method === 'havale' ? "\nHavale bilgileri:\n" . setting('bank_name') . "\n" . setting('bank_holder') . "\nIBAN: " . setting('iban') . "\nAçıklama: {$o['order_no']}\n" : '') . "\nTeşekkür ederiz.\n" . setting('site_name'));
    redirect('/siparis/' . $o['order_no']);
});

function my_order(string $no): ?array
{
    $o = row('SELECT * FROM orders WHERE order_no = ?', [$no]);
    if (!$o) return null;
    if (in_array($no, $_SESSION['my_orders'] ?? [], true) || is_admin()) return $o;
    return null;
}

route('GET', '/odeme/kart/{no}', function ($no) {
    $o = my_order($no);
    if (!$o || $o['payment_status'] === 'odendi' || $o['status'] === 'iptal') redirect('/siparis/' . $no);
    render('pay_card', ['o' => $o, 'error' => null, 'seo' => seo(['title' => 'Kart ile Ödeme', 'noindex' => true])]);
});
route('POST', '/odeme/kart/{no}', function ($no) {
    csrf_check();
    $o = my_order($no);
    if (!$o || $o['payment_status'] === 'odendi') redirect('/siparis/' . $no);
    if (setting('payment_test_mode') !== '1') { render('pay_card', ['o' => $o, 'error' => 'Sanal POS yapılandırılmadı.']); return; }
    $num = preg_replace('/\D/', '', post('card_number'));
    $exp = post('card_exp'); $cvc = preg_replace('/\D/', '', post('card_cvc'));
    $err = null;
    if (!luhn($num) || strlen($num) < 15) $err = 'Kart numarası geçersiz.';
    elseif (!preg_match('#^(0[1-9]|1[0-2])\s*/\s*(\d{2})$#', $exp, $m) || (int) ('20' . $m[2] . $m[1]) < (int) date('Ym')) $err = 'Son kullanma tarihi geçersiz.';
    elseif (strlen($cvc) < 3) $err = 'CVC geçersiz.';
    elseif (mb_strlen(post('card_name')) < 3) $err = 'Kart üzerindeki ismi giriniz.';
    if (!$err && $num === '4000000000000002') { $err = 'Kart bankanız tarafından reddedildi (test: yetersiz bakiye).'; q("UPDATE orders SET payment_status='basarisiz', updated_at=? WHERE id=?", [now(), $o['id']]); }
    if ($err) { render('pay_card', ['o' => $o, 'error' => $err, 'seo' => seo(['title' => 'Kart ile Ödeme', 'noindex' => true])]); return; }
    $_SESSION['pending_3d'][$no] = substr($num, -4);
    redirect('/odeme/3d/' . $no);
});
route('GET', '/odeme/3d/{no}', function ($no) {
    $o = my_order($no);
    if (!$o || empty($_SESSION['pending_3d'][$no])) redirect('/siparis/' . $no);
    render('pay_3d', ['o' => $o, 'error' => null, 'last4' => $_SESSION['pending_3d'][$no]], '');
});
route('POST', '/odeme/3d/{no}', function ($no) {
    csrf_check();
    $o = my_order($no);
    if (!$o || empty($_SESSION['pending_3d'][$no])) redirect('/siparis/' . $no);
    if (post('code') !== '123456') { render('pay_3d', ['o' => $o, 'error' => 'Doğrulama kodu hatalı. (Test kodu: 123456)', 'last4' => $_SESSION['pending_3d'][$no]], ''); return; }
    q("UPDATE orders SET payment_status='odendi', status='odendi', card_last4=?, updated_at=? WHERE id=?", [$_SESSION['pending_3d'][$no], now(), $o['id']]);
    unset($_SESSION['pending_3d'][$no]);
    $o = row('SELECT * FROM orders WHERE id = ?', [$o['id']]);
    notify('Yeni ödenmiş sipariş: ' . $no, order_summary_text($o));
    send_mail($o['email'], 'Ödemeniz alındı – ' . $no, "Merhaba {$o['customer_name']},\n\nÖdemeniz başarıyla alındı.\n\n" . order_summary_text($o) . "\nTeşekkür ederiz.\n" . setting('site_name'));
    flash('success', 'Ödemeniz başarıyla alındı.');
    redirect('/siparis/' . $no);
});

function luhn(string $n): bool
{
    if ($n === '' || !ctype_digit($n)) return false;
    $sum = 0; $alt = false;
    for ($i = strlen($n) - 1; $i >= 0; $i--) { $d = (int) $n[$i]; if ($alt) { $d *= 2; if ($d > 9) $d -= 9; } $sum += $d; $alt = !$alt; }
    return $sum % 10 === 0;
}

route('GET', '/siparis/{no}', function ($no) {
    $o = my_order($no);
    if (!$o) redirect('/siparis-takip?no=' . rawurlencode($no));
    $items = rows('SELECT * FROM order_items WHERE order_id = ?', [$o['id']]);
    render('order', ['o' => $o, 'items' => $items, 'seo' => seo(['title' => 'Sipariş ' . $no, 'noindex' => true])]);
});
route('GET', '/siparis-takip', fn() => render('track', ['error' => null, 'seo' => seo(['title' => 'Sipariş Takibi | ' . setting('site_name')])]));
route('POST', '/siparis-takip', function () {
    csrf_check();
    $no = strtoupper(post('no', 30)); $contact = post('contact', 120);
    $o = row('SELECT * FROM orders WHERE order_no = ?', [$no]);
    $digits = preg_replace('/\D/', '', $contact);
    $match = $o && (mb_strtolower($contact) === mb_strtolower($o['email']) || ($digits !== '' && strlen($digits) >= 10 && str_ends_with(preg_replace('/\D/', '', $o['phone']), substr($digits, -10))));
    if (!$match) { render('track', ['error' => 'Sipariş bulunamadı. Sipariş numarası ve e-posta/telefon bilgisini kontrol edin.', 'seo' => seo(['title' => 'Sipariş Takibi'])]); return; }
    $_SESSION['my_orders'][] = $o['order_no'];
    redirect('/siparis/' . $o['order_no']);
});

/* ---------------- Custom size ---------------- */
route('GET', '/ozel-olcu', fn() => render('custom', ['errors' => [], 'seo' => seo([
    'title' => 'Özel Ölçü İran Halısı Siparişi | ' . setting('site_name'),
    'description' => 'Mekânınıza özel ölçü, renk ve desende el dokuma İran halısı. Metrekare fiyat hesaplayıcı ile anında tahmini fiyat alın, fotoğraf gönderin, teklif isteyin.',
])]));
route('POST', '/api/ozel-olcu-fiyat', function () {
    $e = custom_estimate(post('quality'), (int) post('width'), (int) post('length'), post('shape') ?: 'Dikdörtgen', post('design') ?: 'Katalogdaki desen');
    json_out($e ? ['ok' => true] + $e + ['total_text' => money($e['total']), 'per_m2_text' => money($e['per_m2'])] : ['ok' => false]);
});
route('POST', '/ozel-olcu', function () {
    csrf_check();
    if (is_bot()) redirect('/');
    $d = ['quality' => post('quality'), 'width' => (int) post('width'), 'length' => (int) post('length'), 'shape' => post('shape') ?: 'Dikdörtgen',
        'design' => post('design') ?: 'Katalogdaki desen', 'color' => post('color_pref', 200), 'notes' => post('notes', 3000),
        'name' => post('name', 120), 'phone' => post('phone', 40), 'email' => post('email', 150), 'city' => post('city', 80)];
    if ($d['shape'] === 'Yuvarlak') $d['length'] = $d['width'];
    $errors = [];
    $est = custom_estimate($d['quality'], $d['width'], $d['length'], $d['shape'], $d['design']);
    if (!$est) $errors['size'] = 'Lütfen kalite seçin ve 40 cm – 10 m arası geçerli bir ölçü girin.';
    if (mb_strlen($d['name']) < 3) $errors['name'] = 'Ad soyad giriniz.';
    if (!valid_phone($d['phone'])) $errors['phone'] = 'Geçerli bir telefon giriniz.';
    if ($d['email'] !== '' && !valid_email($d['email'])) $errors['email'] = 'E-posta adresi geçersiz.';
    if (empty($_POST['kvkk'])) $errors['kvkk'] = 'KVKK aydınlatma metnini onaylayınız.';
    if (!$errors && !throttle('custom', 15)) $errors['form'] = 'Lütfen birkaç saniye sonra tekrar deneyin.';
    [$photos, $perr] = $errors ? [[], []] : save_customer_photos('photos', 'ozel-olcu');
    if ($perr) $errors['photos'] = implode(' ', $perr);
    if ($errors) { keep_old(); render('custom', ['errors' => $errors, 'seo' => seo(['title' => 'Özel Ölçü Halı'])]); return; }
    $ref = ref_code('OZ');
    $token = bin2hex(random_bytes(16));
    insert('custom_requests', ['ref' => $ref, 'token' => $token, 'quality_key' => $d['quality'], 'quality_name' => $est['quality'], 'width_cm' => $d['width'], 'length_cm' => $d['length'],
        'shape' => $d['shape'], 'color_pref' => $d['color'], 'design_pref' => $d['design'], 'notes' => $d['notes'], 'estimate' => $est['total'], 'name' => $d['name'], 'phone' => $d['phone'],
        'email' => $d['email'], 'city' => $d['city'], 'photos' => json_encode($photos, JSON_UNESCAPED_UNICODE), 'status' => 'yeni', 'created_at' => now(), 'updated_at' => now()]);
    clear_old();
    $_SESSION['my_quotes'][] = $token;
    notify("Yeni özel ölçü talebi $ref", "{$d['name']} ({$d['phone']})\n{$est['quality']} – {$d['width']}x{$d['length']} {$d['shape']}\nTahmini: " . money($est['total']) . "\nFotoğraf: " . count($photos));
    if ($d['email']) send_mail($d['email'], "Özel ölçü talebiniz alındı – $ref", "Merhaba {$d['name']},\n\nÖzel ölçü halı talebiniz alındı. Uzmanımız en geç 1 iş günü içinde size dönüş yapacak.\nTalebinizi buradan takip edebilirsiniz: " . abs_url('/teklif/' . $token) . "\n\n" . setting('site_name'));
    redirect('/teklif/' . $token);
});
route('GET', '/teklif/{token}', function ($token) {
    $r = row('SELECT * FROM custom_requests WHERE token = ?', [$token]);
    if (!$r) { http_response_code(404); render('error', ['title' => 'Teklif bulunamadı', 'message' => 'Bağlantı hatalı veya süresi dolmuş olabilir.']); return; }
    render('quote', ['r' => $r, 'seo' => seo(['title' => 'Özel Ölçü Teklifi ' . $r['ref'], 'noindex' => true])]);
});
route('POST', '/teklif/{token}/kabul', function ($token) {
    csrf_check();
    $r = row("SELECT * FROM custom_requests WHERE token = ? AND status = 'teklif_verildi' AND offer_price > 0", [$token]);
    if (!$r) { flash('error', 'Bu teklif şu anda onaylanamıyor.'); redirect('/teklif/' . $token); }
    $_SESSION['cart']['o' . $r['id']] = ['type' => 'offer', 'id' => (int) $r['id'], 'qty' => 1];
    flash('success', 'Teklif sepetinize eklendi. Siparişi tamamlayabilirsiniz.');
    redirect('/odeme');
});

/* ---------------- Interior design ---------------- */
function design_packages(): array
{
    return [
        'online' => ['Online Halı Danışmanlığı', 'Ücretsiz', 'Oda fotoğraflarınızı ve ölçülerinizi gönderin; uzmanımız mekânınıza uygun 3–5 halı önerisini renk ve ölçü analiziyle 48 saat içinde iletsin.'],
        'yerinde' => ['Yerinde Keşif & Deneme', money(setting('design_onsite_fee')) . ' (alışverişte iade edilir)', 'İç mimarımız mekânınızı ziyaret eder, ölçü alır ve seçtiğiniz 3 halıyı yerinde denemeniz için getirir.'],
        'proje' => ['İç Mimari Proje Paketi', 'Teklif üzerine', 'Halıdan başlayarak renk paleti, mobilya yerleşimi, aydınlatma ve tekstil seçimini kapsayan komple iç mimari tasarım hizmeti.'],
    ];
}
route('GET', '/ic-mimarlik', fn() => render('design', ['errors' => [], 'seo' => seo([
    'title' => 'İç Mimarlık & Halı Danışmanlığı | ' . setting('site_name'),
    'description' => 'Mekânınıza en uygun İran halısını iç mimarlarımızla seçin. Ücretsiz online danışmanlık, yerinde keşif ve komple iç mimari proje hizmeti.',
])]));
route('POST', '/ic-mimarlik', function () {
    csrf_check();
    if (is_bot()) redirect('/');
    $d = ['package' => post('package'), 'room_type' => post('room_type', 60), 'room_width' => (float) str_replace(',', '.', post('room_width')), 'room_length' => (float) str_replace(',', '.', post('room_length')),
        'style' => post('style', 60), 'budget' => post('budget', 60), 'meeting_type' => post('meeting_type', 30), 'preferred_date' => post('preferred_date', 10), 'preferred_time' => post('preferred_time', 20),
        'address' => post('address', 500), 'notes' => post('notes', 3000), 'name' => post('name', 120), 'phone' => post('phone', 40), 'email' => post('email', 150), 'city' => post('city', 80)];
    $errors = [];
    if (!isset(design_packages()[$d['package']])) $errors['package'] = 'Hizmet paketi seçiniz.';
    if (mb_strlen($d['name']) < 3) $errors['name'] = 'Ad soyad giriniz.';
    if (!valid_phone($d['phone'])) $errors['phone'] = 'Geçerli bir telefon giriniz.';
    if ($d['email'] !== '' && !valid_email($d['email'])) $errors['email'] = 'E-posta adresi geçersiz.';
    if ($d['preferred_date'] !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d['preferred_date']) || $d['preferred_date'] < date('Y-m-d'))) $errors['preferred_date'] = 'Bugünden sonraki bir tarih seçiniz.';
    if ($d['package'] === 'yerinde' && mb_strlen($d['address']) < 10) $errors['address'] = 'Yerinde keşif için adres giriniz.';
    if (empty($_POST['kvkk'])) $errors['kvkk'] = 'KVKK aydınlatma metnini onaylayınız.';
    if (!$errors && !throttle('design', 15)) $errors['form'] = 'Lütfen birkaç saniye sonra tekrar deneyin.';
    [$photos, $perr] = $errors ? [[], []] : save_customer_photos('photos', 'ic-mimarlik', 10);
    if ($perr) $errors['photos'] = implode(' ', $perr);
    if ($errors) { keep_old(); render('design', ['errors' => $errors, 'seo' => seo(['title' => 'İç Mimarlık'])]); return; }
    $ref = ref_code('IM');
    insert('design_requests', $d + ['ref' => $ref, 'photos' => json_encode($photos, JSON_UNESCAPED_UNICODE), 'status' => 'yeni', 'created_at' => now(), 'updated_at' => now()]);
    clear_old();
    notify("Yeni iç mimarlık talebi $ref", "{$d['name']} ({$d['phone']})\nPaket: " . design_packages()[$d['package']][0] . "\nTarih: {$d['preferred_date']} {$d['preferred_time']}\nFotoğraf: " . count($photos));
    if ($d['email']) send_mail($d['email'], "Randevu talebiniz alındı – $ref", "Merhaba {$d['name']},\n\nİç mimarlık danışmanlık talebiniz alındı. Ekibimiz randevunuzu onaylamak için sizi arayacak.\n\nTalep No: $ref\n\n" . setting('site_name'));
    render('thanks', ['title' => 'Randevu talebiniz alındı', 'ref' => $ref, 'message' => 'İç mimarımız en kısa sürede sizi arayarak randevunuzu onaylayacak. ' . (count($photos) ? count($photos) . ' fotoğrafınız bize ulaştı.' : ''), 'seo' => seo(['title' => 'Teşekkürler', 'noindex' => true])]);
});

/* ---------------- Contact & inquiries ---------------- */
route('GET', '/iletisim', fn() => render('contact', ['errors' => [], 'seo' => seo(['title' => 'İletişim | ' . setting('site_name'), 'description' => 'Bize telefon, WhatsApp veya e-posta ile ulaşın. Mağazamızı ziyaret edin.'])]));
route('POST', '/iletisim', function () {
    csrf_check();
    if (is_bot()) redirect('/');
    $type = in_array(post('type'), ['iletisim', 'urun', 'evde-deneme', 'yikama'], true) ? post('type') : 'iletisim';
    $d = ['name' => post('name', 120), 'phone' => post('phone', 40), 'email' => post('email', 150), 'subject' => post('subject', 150), 'body' => post('body', 5000)];
    $pid = (int) post('product_id') ?: null;
    $errors = [];
    if (mb_strlen($d['name']) < 3) $errors['name'] = 'Ad soyad giriniz.';
    if (!valid_phone($d['phone']) && !valid_email($d['email'])) $errors['phone'] = 'Telefon veya e-posta adresinden en az birini doğru giriniz.';
    if (mb_strlen($d['body']) < 5 && $type === 'iletisim') $errors['body'] = 'Mesajınızı yazınız.';
    if (empty($_POST['kvkk'])) $errors['kvkk'] = 'KVKK aydınlatma metnini onaylayınız.';
    if (!$errors && !throttle('contact', 10)) $errors['form'] = 'Lütfen birkaç saniye sonra tekrar deneyin.';
    [$photos, $perr] = $errors ? [[], []] : save_customer_photos('photos', 'mesaj', 5);
    if ($perr) $errors['photos'] = implode(' ', $perr);
    $back = post('back', 300);
    if ($errors) {
        keep_old();
        if ($back && str_starts_with($back, '/')) { foreach ($errors as $er) flash('error', $er); redirect($back . '#soru'); }
        render('contact', ['errors' => $errors, 'seo' => seo(['title' => 'İletişim'])]); return;
    }
    insert('messages', $d + ['type' => $type, 'product_id' => $pid, 'photos' => json_encode($photos, JSON_UNESCAPED_UNICODE), 'status' => 'yeni', 'created_at' => now()]);
    clear_old();
    notify('Yeni mesaj (' . $type . ')', "{$d['name']} {$d['phone']} {$d['email']}\n{$d['subject']}\n\n{$d['body']}");
    $msg = $type === 'evde-deneme' ? 'Evde deneme talebiniz alındı. Uygun gün ve saat için sizi arayacağız.' : 'Mesajınız bize ulaştı. En kısa sürede dönüş yapacağız.';
    if ($back && str_starts_with($back, '/')) { flash('success', $msg); redirect($back); }
    render('thanks', ['title' => 'Teşekkürler', 'ref' => null, 'message' => $msg, 'seo' => seo(['title' => 'Teşekkürler', 'noindex' => true])]);
});
route('POST', '/bulten', function () {
    csrf_check();
    $em = post('email', 150);
    if (valid_email($em)) { q('INSERT OR IGNORE INTO newsletter (email, created_at) VALUES (?, ?)', [mb_strtolower($em), now()]); flash('success', 'Bültenimize kaydoldunuz. Teşekkürler!'); }
    else flash('error', 'Geçerli bir e-posta adresi giriniz.');
    redirect(($_SERVER['HTTP_REFERER'] ?? '/') . '#bulten');
});

/* ---------------- Content pages ---------------- */
route('GET', '/sayfa/{slug}', function ($slug) {
    $pages = require APP . '/data/pages.php';
    if (!isset($pages[$slug])) { http_response_code(404); render('error', ['title' => 'Sayfa bulunamadı', 'message' => '']); return; }
    render('page', ['page' => $pages[$slug], 'slug' => $slug, 'seo' => seo(['title' => $pages[$slug]['title'] . ' | ' . setting('site_name'), 'description' => $pages[$slug]['desc'] ?? seo()['description']])]);
});
route('GET', '/rehber', function () {
    $posts = require APP . '/data/guides.php';
    render('guides', ['posts' => $posts, 'seo' => seo(['title' => 'Halı Rehberi | ' . setting('site_name'), 'description' => 'İran halısı nasıl seçilir, orijinal halı nasıl anlaşılır, halı bakımı ve yıkama hakkında uzman rehberleri.'])]);
});
route('GET', '/rehber/{slug}', function ($slug) {
    $posts = require APP . '/data/guides.php';
    if (!isset($posts[$slug])) { http_response_code(404); render('error', ['title' => 'Yazı bulunamadı', 'message' => '']); return; }
    $p = $posts[$slug];
    render('guide', ['post' => $p, 'slug' => $slug, 'posts' => $posts, 'seo' => seo(['title' => $p['title'] . ' | ' . setting('site_name'), 'description' => $p['desc'], 'type' => 'article',
        'jsonld' => ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $p['title'], 'description' => $p['desc'], 'author' => ['@type' => 'Organization', 'name' => setting('site_name')]]])]);
});

/* ---------------- SEO files ---------------- */
route('GET', '/robots.txt', function () {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /yonetim\nDisallow: /sepet\nDisallow: /odeme\nDisallow: /siparis\nDisallow: /teklif\nSitemap: " . abs_url('/sitemap.xml') . "\n";
});
route('GET', '/sitemap.xml', function () {
    header('Content-Type: application/xml; charset=utf-8');
    $u = ['/', '/halilar', '/ozel-olcu', '/ic-mimarlik', '/iletisim', '/rehber'];
    foreach (origins() as $o) $u[] = '/koleksiyon/' . slugify($o['origin']);
    foreach (rows("SELECT slug FROM products WHERE status='active'") as $p) $u[] = '/hali/' . $p['slug'];
    foreach (array_keys(require APP . '/data/pages.php') as $s) $u[] = '/sayfa/' . $s;
    foreach (array_keys(require APP . '/data/guides.php') as $s) $u[] = '/rehber/' . $s;
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($u as $x) echo '<url><loc>' . e(abs_url(implode('/', array_map('rawurlencode', explode('/', $x))))) . '</loc></url>';
    echo '</urlset>';
});
