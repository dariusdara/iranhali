<?php
declare(strict_types=1);

function admin_render(string $view, array $data = []): void
{
    $data['seo'] = seo(['title' => ($data['title'] ?? 'Yönetim') . ' | Yönetim', 'noindex' => true]);
    render('admin/' . $view, $data, 'admin/layout');
}

route('GET', '/yonetim/giris', function () {
    if (is_admin()) redirect('/yonetim');
    render('admin/login', ['error' => null, 'seo' => seo(['title' => 'Yönetim girişi', 'noindex' => true])], '');
});
route('POST', '/yonetim/giris', function () {
    csrf_check();
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
    if ($_SESSION['login_attempts'] > 8 && time() - ($_SESSION['login_last'] ?? 0) < 300) {
        render('admin/login', ['error' => 'Çok fazla deneme. 5 dakika sonra tekrar deneyin.'], ''); return;
    }
    $_SESSION['login_last'] = time();
    $a = row('SELECT * FROM admins WHERE email = ?', [mb_strtolower(post('email', 150))]);
    if (!$a || !password_verify(post('password', 200), $a['password_hash'])) {
        usleep(400000);
        render('admin/login', ['error' => 'E-posta veya şifre hatalı.'], ''); return;
    }
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $a['id'];
    $_SESSION['admin_name'] = $a['name'];
    $_SESSION['login_attempts'] = 0;
    log_event("admin login {$a['email']} " . ($_SERVER['REMOTE_ADDR'] ?? ''));
    redirect('/yonetim');
});
route('POST', '/yonetim/cikis', function () { csrf_check(); unset($_SESSION['admin_id'], $_SESSION['admin_name']); session_regenerate_id(true); redirect('/yonetim/giris'); });

route('GET', '/yonetim', function () {
    require_admin(); crm_sync();
    $paid = "status NOT IN ('iptal','iade') AND payment_status = 'odendi'";
    $stats = [
        'orders_today' => (int) val("SELECT COUNT(*) FROM orders WHERE date(created_at) = date('now','localtime')"),
        'revenue_month' => (float) val("SELECT COALESCE(SUM(total),0) FROM orders WHERE $paid AND strftime('%Y-%m', created_at) = ?", [date('Y-m')]),
        'pending_orders' => (int) val("SELECT COUNT(*) FROM orders WHERE status IN ('odeme_bekleniyor','odendi','hazirlaniyor')"),
        'new_custom' => (int) val("SELECT COUNT(*) FROM custom_requests WHERE status = 'yeni'"),
        'new_design' => (int) val("SELECT COUNT(*) FROM design_requests WHERE status = 'yeni'"),
        'new_msgs' => (int) val("SELECT COUNT(*) FROM messages WHERE status = 'yeni'"),
        'active_products' => (int) val("SELECT COUNT(*) FROM products WHERE status='active' AND stock > 0"),
        'stock_value' => (float) val("SELECT COALESCE(SUM(price*stock),0) FROM products WHERE status='active'"),
    ];
    $stats['commission_month'] = $stats['revenue_month'] * (float) setting('commission_rate') / 100;
    $orders = rows('SELECT * FROM orders ORDER BY id DESC LIMIT 8');
    $custom = rows("SELECT * FROM custom_requests ORDER BY id DESC LIMIT 5");
    $design = rows("SELECT * FROM design_requests ORDER BY id DESC LIMIT 5");
    $top = rows("SELECT title, views, slug FROM products WHERE status='active' ORDER BY views DESC LIMIT 5");
    $reminders = rows("SELECT n.*, c.name FROM crm_notes n JOIN customers c ON c.id = n.customer_id WHERE n.done = 0 AND n.remind_at IS NOT NULL AND n.remind_at <> '' AND date(n.remind_at) <= date('now','localtime','+1 day') ORDER BY n.remind_at LIMIT 8");
    $ledgerMonth = ['gelir' => (float) val("SELECT COALESCE(SUM(amount),0) FROM ledger WHERE kind='gelir' AND strftime('%Y-%m', entry_date) = ?", [date('Y-m')]), 'gider' => (float) val("SELECT COALESCE(SUM(amount),0) FROM ledger WHERE kind='gider' AND strftime('%Y-%m', entry_date) = ?", [date('Y-m')])];
    admin_render('dashboard', compact('stats', 'orders', 'custom', 'design', 'top', 'reminders', 'ledgerMonth') + ['title' => 'Özet']);
});

/* ---------- products ---------- */
route('GET', '/yonetim/urunler', function () {
    require_admin();
    $q = get('q'); $st = get('durum');
    $w = ["status <> 'deleted'"]; $p = [];
    if ($q !== '') { $w[] = '(title LIKE ? OR origin LIKE ? OR slug LIKE ?)'; array_push($p, "%$q%", "%$q%", "%$q%"); }
    if ($st === 'tukenen') $w[] = 'stock < 1'; elseif ($st === 'pasif') $w[] = "status = 'draft'";
    $items = rows('SELECT * FROM products WHERE ' . implode(' AND ', $w) . ' ORDER BY id DESC', $p);
    admin_render('products', ['items' => $items, 'title' => 'Ürünler']);
});
route('GET', '/yonetim/urun/yeni', function () {
    require_admin();
    admin_render('product_form', ['p' => ['id' => 0, 'slug' => '', 'title' => '', 'origin' => '', 'material' => 'Yün', 'knot_density' => '', 'raj' => '', 'width_cm' => '', 'length_cm' => '', 'shape' => 'Dikdörtgen', 'color' => '', 'age' => 'Yeni', 'year' => '', 'pile' => '', 'weight' => '', 'price' => '', 'old_price' => '', 'stock' => 1, 'featured' => 0, 'status' => 'active', 'description' => '', 'images' => '[]'], 'errors' => [], 'title' => 'Yeni ürün']);
});
route('GET', '/yonetim/urun/{id}', function ($id) {
    require_admin();
    $p = row("SELECT * FROM products WHERE id = ? AND status <> 'deleted'", [(int) $id]);
    if (!$p) redirect('/yonetim/urunler');
    admin_render('product_form', ['p' => $p, 'errors' => [], 'title' => $p['title']]);
});
route('POST', '/yonetim/urun/{id}', function ($id) {
    require_admin(); csrf_check();
    $id = (int) $id;
    $existing = $id ? row('SELECT * FROM products WHERE id = ?', [$id]) : null;
    $d = [
        'title' => post('title', 200), 'origin' => post('origin', 60), 'material' => post('material', 80), 'knot_density' => (int) preg_replace('/\D/', '', post('knot_density')),
        'raj' => post('raj', 30), 'width_cm' => (int) post('width_cm'), 'length_cm' => (int) post('length_cm'), 'shape' => post('shape', 30) ?: 'Dikdörtgen',
        'color' => post('color', 40), 'age' => post('age', 30) ?: 'Yeni', 'year' => post('year') !== '' ? (int) post('year') : null, 'pile' => post('pile', 30),
        'weight' => post('weight') !== '' ? (float) str_replace(',', '.', post('weight')) : null, 'price' => (float) str_replace(['.', ','], ['', '.'], post('price')),
        'old_price' => post('old_price') !== '' ? (float) str_replace(['.', ','], ['', '.'], post('old_price')) : null, 'stock' => max(0, (int) post('stock')),
        'featured' => post('featured') ? 1 : 0, 'status' => post('status') === 'draft' ? 'draft' : 'active', 'description' => post('description', 10000),
    ];
    if ($d['shape'] === 'Yuvarlak' && !$d['length_cm']) $d['length_cm'] = $d['width_cm'];
    $errors = [];
    if (mb_strlen($d['title']) < 3) $errors['title'] = 'Başlık giriniz.';
    if ($d['origin'] === '') $errors['origin'] = 'Menşe giriniz.';
    if ($d['width_cm'] < 10 || $d['length_cm'] < 10) $errors['size'] = 'Ölçüleri giriniz.';
    if ($d['price'] <= 0) $errors['price'] = 'Fiyat giriniz.';
    // images: keep order from hidden field, remove deleted, append uploaded
    $imgs = json_decode($existing['images'] ?? '[]', true) ?: [];
    $keep = array_values(array_filter(explode("\n", str_replace("\r", '', post('images_order', 5000)))));
    if ($existing) $imgs = array_values(array_filter($keep, fn($i) => in_array($i, $imgs, true)));
    $imgs = array_merge($imgs, save_product_images('new_images'));
    $d['images'] = json_encode(array_values($imgs));
    $slug = slugify(post('slug', 200) ?: ($d['title'] . ' ' . $d['width_cm'] . 'x' . $d['length_cm']));
    $base = $slug; $n = 2;
    while (val('SELECT COUNT(*) FROM products WHERE slug = ? AND id <> ?', [$slug, $id])) $slug = $base . '-' . $n++;
    $d['slug'] = $slug;
    if ($errors) { admin_render('product_form', ['p' => $d + ['id' => $id], 'errors' => $errors, 'title' => 'Ürün']); return; }
    $d['updated_at'] = now();
    if ($existing) { update('products', $id, $d); flash('success', 'Ürün güncellendi.'); }
    else { $d['created_at'] = now(); $id = insert('products', $d); flash('success', 'Ürün eklendi.'); }
    redirect('/yonetim/urun/' . $id);
});
route('POST', '/yonetim/urun/{id}/sil', function ($id) {
    require_admin(); csrf_check();
    q("UPDATE products SET status = 'deleted', updated_at = ? WHERE id = ?", [now(), (int) $id]);
    flash('success', 'Ürün silindi.');
    redirect('/yonetim/urunler');
});

/* ---------- orders ---------- */
route('GET', '/yonetim/siparisler', function () {
    require_admin();
    $st = get('durum'); $q = get('q');
    $w = ['1=1']; $p = [];
    if ($st !== '') { $w[] = 'status = ?'; $p[] = $st; }
    if ($q !== '') { $w[] = '(order_no LIKE ? OR customer_name LIKE ? OR email LIKE ? OR phone LIKE ?)'; array_push($p, "%$q%", "%$q%", "%$q%", "%$q%"); }
    $items = rows('SELECT * FROM orders WHERE ' . implode(' AND ', $w) . ' ORDER BY id DESC LIMIT 500', $p);
    admin_render('orders', ['items' => $items, 'title' => 'Siparişler']);
});
route('GET', '/yonetim/siparisler.csv', function () {
    require_admin();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="siparisler-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Sipariş No', 'Tarih', 'Müşteri', 'Telefon', 'E-posta', 'İl', 'Durum', 'Ödeme', 'Ödeme Durumu', 'Ara Toplam', 'İndirim', 'Kargo', 'Toplam', 'Komisyon'], ';');
    $rate = (float) setting('commission_rate') / 100;
    foreach (rows('SELECT * FROM orders ORDER BY id DESC') as $o)
        fputcsv($out, [$o['order_no'], $o['created_at'], $o['customer_name'], $o['phone'], $o['email'], $o['city'], status_label($o['status']), payment_label($o['payment_method']), status_label($o['payment_status']), $o['subtotal'], $o['discount'], $o['shipping'], $o['total'], round($o['total'] * $rate, 2)], ';');
    exit;
});
route('GET', '/yonetim/siparis/{id}', function ($id) {
    require_admin();
    $o = row('SELECT * FROM orders WHERE id = ?', [(int) $id]);
    if (!$o) redirect('/yonetim/siparisler');
    $items = rows('SELECT * FROM order_items WHERE order_id = ?', [$o['id']]);
    admin_render('order', ['o' => $o, 'items' => $items, 'title' => 'Sipariş ' . $o['order_no']]);
});
route('POST', '/yonetim/siparis/{id}', function ($id) {
    require_admin(); csrf_check();
    $o = row('SELECT * FROM orders WHERE id = ?', [(int) $id]);
    if (!$o) redirect('/yonetim/siparisler');
    $status = post('status');
    if (!in_array($status, order_statuses(), true)) $status = $o['status'];
    $pay = in_array(post('payment_status'), ['beklemede', 'odendi', 'basarisiz', 'iade'], true) ? post('payment_status') : $o['payment_status'];
    if (in_array($status, ['iptal', 'iade'], true) && !in_array($o['status'], ['iptal', 'iade'], true)) restock_order((int) $o['id']);
    if (!in_array($status, ['iptal', 'iade'], true) && in_array($o['status'], ['iptal', 'iade'], true)) {
        foreach (rows('SELECT product_id, qty FROM order_items WHERE order_id = ? AND product_id IS NOT NULL', [$o['id']]) as $it) q('UPDATE products SET stock = MAX(0, stock - ?) WHERE id = ?', [$it['qty'], $it['product_id']]);
    }
    update('orders', (int) $o['id'], ['status' => $status, 'payment_status' => $pay, 'cargo_company' => post('cargo_company', 60), 'tracking_no' => post('tracking_no', 60), 'admin_note' => post('admin_note', 3000), 'updated_at' => now()]);
    if ($status !== $o['status'] && post('notify_customer')) {
        $msg = "Merhaba {$o['customer_name']},\n\n{$o['order_no']} numaralı siparişinizin durumu: " . status_label($status) . "\n";
        if ($status === 'kargoda' && post('tracking_no')) $msg .= 'Kargo: ' . post('cargo_company') . ' – Takip no: ' . post('tracking_no') . "\n";
        send_mail($o['email'], 'Sipariş durumu: ' . status_label($status), $msg . "\n" . setting('site_name'));
    }
    flash('success', 'Sipariş güncellendi.');
    redirect('/yonetim/siparis/' . $o['id']);
});

/* ---------- custom requests ---------- */
route('GET', '/yonetim/ozel-olcu', function () {
    require_admin();
    $st = get('durum');
    $items = $st ? rows('SELECT * FROM custom_requests WHERE status = ? ORDER BY id DESC', [$st]) : rows('SELECT * FROM custom_requests ORDER BY id DESC');
    admin_render('customs', ['items' => $items, 'title' => 'Özel ölçü talepleri']);
});
route('GET', '/yonetim/ozel-olcu/{id}', function ($id) {
    require_admin();
    $r = row('SELECT * FROM custom_requests WHERE id = ?', [(int) $id]);
    if (!$r) redirect('/yonetim/ozel-olcu');
    admin_render('custom', ['r' => $r, 'title' => 'Talep ' . $r['ref']]);
});
route('POST', '/yonetim/ozel-olcu/{id}', function ($id) {
    require_admin(); csrf_check();
    $r = row('SELECT * FROM custom_requests WHERE id = ?', [(int) $id]);
    if (!$r) redirect('/yonetim/ozel-olcu');
    $status = in_array(post('status'), ['yeni', 'inceleniyor', 'teklif_verildi', 'onaylandi', 'uretimde', 'tamamlandi', 'iptal'], true) ? post('status') : $r['status'];
    $offer = post('offer_price') !== '' ? (float) str_replace(['.', ','], ['', '.'], post('offer_price')) : null;
    if ($status === 'teklif_verildi' && (!$offer || $offer <= 0)) { flash('error', 'Teklif durumuna geçmek için teklif fiyatı girin.'); redirect('/yonetim/ozel-olcu/' . $r['id']); }
    update('custom_requests', (int) $r['id'], ['status' => $status, 'offer_price' => $offer, 'offer_days' => post('offer_days') !== '' ? (int) post('offer_days') : null, 'offer_note' => post('offer_note', 3000), 'admin_note' => post('admin_note', 3000), 'updated_at' => now()]);
    if ($status === 'teklif_verildi' && $r['status'] !== 'teklif_verildi' && $r['email'])
        send_mail($r['email'], "Özel ölçü teklifiniz hazır – {$r['ref']}", "Merhaba {$r['name']},\n\nTalebiniz için teklifimiz: " . money($offer) . "\nTeklifi görüntülemek ve onaylamak için: " . abs_url('/teklif/' . $r['token']) . "\n\n" . setting('site_name'));
    flash('success', 'Talep güncellendi.' . ($status === 'teklif_verildi' ? ' Müşteriye teklif bağlantısını gönderebilirsiniz.' : ''));
    redirect('/yonetim/ozel-olcu/' . $r['id']);
});

/* ---------- design requests ---------- */
route('GET', '/yonetim/ic-mimarlik', function () {
    require_admin();
    $st = get('durum');
    $items = $st ? rows('SELECT * FROM design_requests WHERE status = ? ORDER BY id DESC', [$st]) : rows('SELECT * FROM design_requests ORDER BY id DESC');
    admin_render('designs', ['items' => $items, 'title' => 'İç mimarlık talepleri']);
});
route('GET', '/yonetim/ic-mimarlik/{id}', function ($id) {
    require_admin();
    $r = row('SELECT * FROM design_requests WHERE id = ?', [(int) $id]);
    if (!$r) redirect('/yonetim/ic-mimarlik');
    admin_render('design', ['r' => $r, 'title' => 'Talep ' . $r['ref']]);
});
route('POST', '/yonetim/ic-mimarlik/{id}', function ($id) {
    require_admin(); csrf_check();
    $r = row('SELECT * FROM design_requests WHERE id = ?', [(int) $id]);
    if (!$r) redirect('/yonetim/ic-mimarlik');
    $status = in_array(post('status'), ['yeni', 'inceleniyor', 'randevu', 'tamamlandi', 'iptal'], true) ? post('status') : $r['status'];
    $appt = post('appointment_at', 20);
    update('design_requests', (int) $r['id'], ['status' => $status, 'appointment_at' => $appt ? str_replace('T', ' ', $appt) : null, 'admin_note' => post('admin_note', 3000), 'updated_at' => now()]);
    if ($status === 'randevu' && $appt && $r['email'] && post('notify_customer'))
        send_mail($r['email'], 'Randevunuz onaylandı', "Merhaba {$r['name']},\n\nİç mimarlık randevunuz " . tr_date(str_replace('T', ' ', $appt)) . " olarak planlanmıştır.\n\n" . setting('site_name'));
    flash('success', 'Talep güncellendi.');
    redirect('/yonetim/ic-mimarlik/' . $r['id']);
});

/* ---------- messages ---------- */
route('GET', '/yonetim/mesajlar', function () {
    require_admin();
    $items = rows('SELECT m.*, p.title product_title, p.slug product_slug FROM messages m LEFT JOIN products p ON p.id = m.product_id ORDER BY m.id DESC LIMIT 500');
    admin_render('messages', ['items' => $items, 'title' => 'Mesajlar']);
});
route('POST', '/yonetim/mesaj/{id}', function ($id) {
    require_admin(); csrf_check();
    $st = in_array(post('status'), ['yeni', 'okundu', 'yanitlandi'], true) ? post('status') : 'okundu';
    q('UPDATE messages SET status = ? WHERE id = ?', [$st, (int) $id]);
    redirect('/yonetim/mesajlar#m' . (int) $id);
});

/* ---------- private files ---------- */
route('GET', '/yonetim/dosya', function () {
    require_admin();
    $rel = get('p', 300);
    $path = realpath(DATA . '/uploads/' . $rel);
    $root = realpath(DATA . '/uploads');
    if (!$path || !$root || !str_starts_with($path, $root . DIRECTORY_SEPARATOR) || !is_file($path)) { http_response_code(404); exit('Dosya bulunamadı'); }
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'heic' => 'image/heic', 'pdf' => 'application/pdf'];
    header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=3600');
    if (get('indir') || $ext === 'heic') header('Content-Disposition: attachment; filename="' . basename($path) . '"');
    readfile($path);
    exit;
});

/* ---------- coupons, newsletter ---------- */
route('GET', '/yonetim/kuponlar', function () {
    require_admin();
    admin_render('coupons', ['items' => rows('SELECT * FROM coupons ORDER BY id DESC'), 'subs' => rows('SELECT * FROM newsletter ORDER BY id DESC'), 'title' => 'Kuponlar & bülten']);
});
route('POST', '/yonetim/kuponlar', function () {
    require_admin(); csrf_check();
    if (post('delete')) q('DELETE FROM coupons WHERE id = ?', [(int) post('delete')]);
    elseif (post('toggle')) q('UPDATE coupons SET active = 1 - active WHERE id = ?', [(int) post('toggle')]);
    else {
        $code = mb_strtoupper(preg_replace('/[^A-Za-z0-9]/', '', post('code', 30)));
        $pct = (float) post('percent');
        if ($code && $pct > 0 && $pct <= 90) { q('INSERT OR IGNORE INTO coupons (code, percent, active, created_at) VALUES (?, ?, 1, ?)', [$code, $pct, now()]); flash('success', 'Kupon eklendi.'); }
        else flash('error', 'Geçerli bir kod ve %1–90 arası oran giriniz.');
    }
    redirect('/yonetim/kuponlar');
});

/* ---------- report ---------- */
route('GET', '/yonetim/rapor', function () {
    require_admin();
    $rate = (float) setting('commission_rate');
    $months = rows("SELECT strftime('%Y-%m', created_at) ym, COUNT(*) n, SUM(total) total, SUM(shipping) ship FROM orders WHERE payment_status = 'odendi' AND status NOT IN ('iptal','iade') GROUP BY ym ORDER BY ym DESC LIMIT 24");
    $byOrigin = rows("SELECT p.origin, COUNT(*) n, SUM(oi.price*oi.qty) total FROM order_items oi JOIN orders o ON o.id = oi.order_id LEFT JOIN products p ON p.id = oi.product_id WHERE o.payment_status = 'odendi' AND o.status NOT IN ('iptal','iade') GROUP BY p.origin ORDER BY total DESC");
    $pending = (float) val("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status <> 'odendi' AND status NOT IN ('iptal','iade')");
    admin_render('report', compact('months', 'byOrigin', 'rate', 'pending') + ['title' => 'Satış & komisyon raporu']);
});

/* ---------- settings ---------- */
route('GET', '/yonetim/ayarlar', function () { require_admin(); admin_render('settings', ['title' => 'Ayarlar']); });
route('POST', '/yonetim/ayarlar', function () {
    require_admin(); csrf_check();
    $section = post('section');
    if ($section === 'general') {
        foreach (['site_name', 'tagline', 'phone', 'whatsapp', 'email', 'notify_email', 'address', 'working_hours', 'instagram', 'bank_name', 'bank_holder', 'iban', 'shipping_fee', 'free_shipping_over', 'commission_rate', 'design_onsite_fee', 'company_title', 'mersis'] as $k)
            if (isset($_POST[$k])) set_setting($k, post($k, 500));
        set_setting('payment_test_mode', post('payment_test_mode') ? '1' : '0');
        flash('success', 'Ayarlar kaydedildi.');
    } elseif ($section === 'pricing') {
        $rows = [];
        foreach ((array) ($_POST['pq'] ?? []) as $r) {
            if (!is_array($r) || trim((string) ($r['name'] ?? '')) === '' || (float) ($r['per_m2'] ?? 0) <= 0) continue;
            $rows[] = ['key' => slugify((string) ($r['key'] ?: $r['name'])), 'name' => mb_substr(trim((string) $r['name']), 0, 80), 'per_m2' => (float) $r['per_m2'], 'days' => mb_substr(trim((string) ($r['days'] ?? '')), 0, 20)];
        }
        if ($rows) { set_setting('custom_pricing', json_encode($rows, JSON_UNESCAPED_UNICODE)); flash('success', 'Özel ölçü fiyat listesi güncellendi.'); }
        else flash('error', 'En az bir geçerli satır gerekli.');
    } elseif ($section === 'password') {
        $a = row('SELECT * FROM admins WHERE id = ?', [$_SESSION['admin_id']]);
        if (!password_verify(post('current', 200), $a['password_hash'])) flash('error', 'Mevcut şifre hatalı.');
        elseif (mb_strlen(post('new', 200)) < 10) flash('error', 'Yeni şifre en az 10 karakter olmalı.');
        elseif (post('new', 200) !== post('new2', 200)) flash('error', 'Yeni şifreler eşleşmiyor.');
        else {
            q('UPDATE admins SET password_hash = ?, email = ? WHERE id = ?', [password_hash(post('new', 200), PASSWORD_DEFAULT), valid_email(post('email', 150)) ? mb_strtolower(post('email', 150)) : $a['email'], $a['id']]);
            flash('success', 'Giriş bilgileri güncellendi.');
        }
    }
    redirect('/yonetim/ayarlar');
});
