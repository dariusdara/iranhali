<?php
declare(strict_types=1);

/* ---------- CRM ---------- */

function customer_list_query(): array
{
    $q = get('q'); $tag = get('etiket'); $w = ['1=1']; $p = [];
    if ($q !== '') {
        $w[] = '(c.name LIKE ? OR c.email LIKE ? OR c.phone LIKE ? OR c.company LIKE ? OR c.phone_key LIKE ?)';
        $like = '%' . $q . '%'; array_push($p, $like, $like, $like, $like, '%' . preg_replace('/\D/', '', $q) . '%');
        if (!preg_replace('/\D/', '', $q)) { array_pop($p); $p[] = '__none__'; }
    }
    if ($tag !== '') { $w[] = "(',' || REPLACE(c.tags, ', ', ',') || ',') LIKE ?"; $p[] = '%,' . $tag . ',%'; }
    $sort = ['son' => 'last_at DESC', 'harcama' => 'spent DESC', 'bakiye' => 'balance DESC', 'ad' => 'c.name COLLATE NOCASE'][get('sirala')] ?? 'last_at DESC';
    $sql = "SELECT c.*,
        (SELECT COUNT(*) FROM orders o WHERE o.customer_id = c.id AND o.status NOT IN ('iptal','iade')) order_count,
        (SELECT COALESCE(SUM(total),0) FROM orders o WHERE o.customer_id = c.id AND o.payment_status = 'odendi' AND o.status NOT IN ('iptal','iade')) spent,
        (SELECT COUNT(*) FROM custom_requests r WHERE r.customer_id = c.id) + (SELECT COUNT(*) FROM design_requests d WHERE d.customer_id = c.id) req_count,
        (SELECT COALESCE(SUM(total),0) FROM orders o WHERE o.customer_id = c.id AND o.status NOT IN ('iptal','iade'))
          + (SELECT COALESCE(SUM(amount),0) FROM ledger l WHERE l.customer_id = c.id AND l.kind = 'borc')
          - (SELECT COALESCE(SUM(CASE WHEN kind='gelir' THEN amount WHEN kind='gider' AND category='Satış iadesi' THEN -amount ELSE 0 END),0) FROM ledger l WHERE l.customer_id = c.id) balance,
        MAX(c.updated_at,
            COALESCE((SELECT MAX(created_at) FROM orders o WHERE o.customer_id = c.id), ''),
            COALESCE((SELECT MAX(created_at) FROM custom_requests r WHERE r.customer_id = c.id), ''),
            COALESCE((SELECT MAX(created_at) FROM design_requests d WHERE d.customer_id = c.id), ''),
            COALESCE((SELECT MAX(created_at) FROM messages m WHERE m.customer_id = c.id), ''),
            COALESCE((SELECT MAX(created_at) FROM crm_notes n WHERE n.customer_id = c.id), '')) last_at,
        (SELECT MIN(remind_at) FROM crm_notes n WHERE n.customer_id = c.id AND n.done = 0 AND n.remind_at IS NOT NULL AND n.remind_at <> '') next_remind
        FROM customers c WHERE " . implode(' AND ', $w) . " ORDER BY $sort";
    return [$sql, $p];
}

route('GET', '/yonetim/musteriler', function () {
    require_admin(); crm_sync();
    [$sql, $p] = customer_list_query();
    $all = rows($sql, $p);
    $per = 50; $page = max(1, (int) get('sayfa')); $total = count($all);
    $items = array_slice($all, ($page - 1) * $per, $per);
    $tags = [];
    foreach (rows("SELECT tags FROM customers WHERE tags <> ''") as $r) foreach (customer_tags($r) as $t) $tags[$t] = ($tags[$t] ?? 0) + 1;
    ksort($tags);
    $stats = [
        'count' => (int) val('SELECT COUNT(*) FROM customers'),
        'buyers' => (int) val("SELECT COUNT(DISTINCT customer_id) FROM orders WHERE customer_id > 0 AND payment_status = 'odendi' AND status NOT IN ('iptal','iade')"),
        'new_month' => (int) val("SELECT COUNT(*) FROM customers WHERE strftime('%Y-%m', created_at) = ?", [date('Y-m')]),
        'due' => due_reminders_count(),
    ];
    admin_render('customers', compact('items', 'total', 'page', 'per', 'tags', 'stats') + ['title' => 'Müşteriler (CRM)']);
});

route('GET', '/yonetim/musteriler.csv', function () {
    require_admin(); crm_sync();
    [$sql, $p] = customer_list_query();
    $lines = array_map(fn($c) => [$c['id'], $c['name'], $c['phone'], $c['email'], $c['city'], $c['company'], $c['tax_no'], $c['tags'], crm_sources()[$c['source']] ?? $c['source'], $c['order_count'], $c['spent'], round((float) $c['balance'], 2), $c['created_at']], rows($sql, $p));
    csv_out('musteriler-' . date('Ymd') . '.csv', ['ID', 'Ad Soyad', 'Telefon', 'E-posta', 'Şehir', 'Firma', 'Vergi/TC No', 'Etiketler', 'Kaynak', 'Sipariş', 'Toplam harcama', 'Açık bakiye', 'Kayıt tarihi'], $lines);
});

function customer_form_data(): array
{
    $phone = post('phone', 40); $email = post('email', 150);
    return ['name' => post('name', 120), 'phone' => $phone ?: null, 'phone_key' => phone_key($phone), 'email' => $email ?: null, 'email_key' => email_key($email),
        'city' => post('city', 60) ?: null, 'address' => post('address', 500) ?: null, 'company' => post('company', 150) ?: null, 'tax_no' => post('tax_no', 30) ?: null,
        'tags' => implode(', ', array_unique(array_filter(array_map(fn($t) => mb_substr(trim($t), 0, 30), explode(',', post('tags', 300)))))), 'notes' => post('notes', 3000) ?: null, 'updated_at' => now()];
}

route('GET', '/yonetim/musteri/yeni', function () {
    require_admin();
    admin_render('customer_new', ['title' => 'Yeni müşteri']);
});
route('POST', '/yonetim/musteri/yeni', function () {
    require_admin(); csrf_check();
    $d = customer_form_data();
    if ($d['name'] === '') { flash('error', 'Ad soyad gerekli.'); redirect('/yonetim/musteri/yeni'); }
    if ($d['phone_key'] && ($dup = row('SELECT id FROM customers WHERE phone_key = ?', [$d['phone_key']]))) { flash('info', 'Bu telefonla kayıtlı müşteri zaten var.'); redirect('/yonetim/musteri/' . $dup['id']); }
    $id = insert('customers', $d + ['source' => 'manuel', 'created_at' => now()]);
    flash('success', 'Müşteri eklendi.');
    redirect('/yonetim/musteri/' . $id);
});

route('GET', '/yonetim/musteri/{id}', function ($id) {
    require_admin(); crm_sync();
    $c = row('SELECT * FROM customers WHERE id = ?', [(int) $id]);
    if (!$c) redirect('/yonetim/musteriler');
    $bal = customer_balance((int) $c['id']);
    $timeline = customer_timeline((int) $c['id']);
    $reminders = rows("SELECT * FROM crm_notes WHERE customer_id = ? AND done = 0 AND remind_at IS NOT NULL AND remind_at <> '' ORDER BY remind_at", [$c['id']]);
    $openOrders = rows("SELECT * FROM orders WHERE customer_id = ? AND status NOT IN ('iptal','iade') AND payment_status <> 'odendi' ORDER BY id DESC", [$c['id']]);
    $stats = [
        'orders' => (int) val("SELECT COUNT(*) FROM orders WHERE customer_id = ? AND status NOT IN ('iptal','iade')", [$c['id']]),
        'spent' => (float) val("SELECT COALESCE(SUM(total),0) FROM orders WHERE customer_id = ? AND payment_status = 'odendi' AND status NOT IN ('iptal','iade')", [$c['id']]),
        'requests' => (int) val('SELECT (SELECT COUNT(*) FROM custom_requests WHERE customer_id = ?) + (SELECT COUNT(*) FROM design_requests WHERE customer_id = ?)', [$c['id'], $c['id']]),
    ];
    admin_render('customer', compact('c', 'bal', 'timeline', 'reminders', 'openOrders', 'stats') + ['title' => $c['name']]);
});
route('POST', '/yonetim/musteri/{id}', function ($id) {
    require_admin(); csrf_check();
    $c = row('SELECT * FROM customers WHERE id = ?', [(int) $id]);
    if (!$c) redirect('/yonetim/musteriler');
    $d = customer_form_data();
    if ($d['name'] === '') $d['name'] = $c['name'];
    update('customers', (int) $c['id'], $d);
    flash('success', 'Müşteri bilgileri kaydedildi.');
    redirect('/yonetim/musteri/' . $c['id']);
});
route('POST', '/yonetim/musteri/{id}/sil', function ($id) {
    require_admin(); csrf_check();
    $cid = (int) $id;
    $linked = (int) val('SELECT (SELECT COUNT(*) FROM orders WHERE customer_id = ?) + (SELECT COUNT(*) FROM custom_requests WHERE customer_id = ?) + (SELECT COUNT(*) FROM design_requests WHERE customer_id = ?) + (SELECT COUNT(*) FROM ledger WHERE customer_id = ?)', [$cid, $cid, $cid, $cid]);
    if ($linked) { flash('error', 'Siparişi, talebi veya muhasebe kaydı olan müşteri silinemez.'); redirect('/yonetim/musteri/' . $cid); }
    q('UPDATE messages SET customer_id = 0 WHERE customer_id = ?', [$cid]);
    q('DELETE FROM customers WHERE id = ?', [$cid]);
    flash('success', 'Müşteri silindi.');
    redirect('/yonetim/musteriler');
});

route('POST', '/yonetim/musteri/{id}/not', function ($id) {
    require_admin(); csrf_check();
    $c = row('SELECT id FROM customers WHERE id = ?', [(int) $id]);
    if (!$c) redirect('/yonetim/musteriler');
    $body = post('body', 3000); $kind = array_key_exists(post('kind'), crm_note_kinds()) ? post('kind') : 'not';
    $remind = post('remind_at', 20);
    $remind = preg_match('/^\d{4}-\d{2}-\d{2}(T\d{2}:\d{2})?$/', $remind) ? str_replace('T', ' ', $remind) : null;
    if ($body === '' && !$remind) { flash('error', 'Not boş olamaz.'); redirect('/yonetim/musteri/' . $c['id']); }
    insert('crm_notes', ['customer_id' => (int) $c['id'], 'kind' => $kind, 'body' => $body ?: 'Hatırlatma', 'remind_at' => $remind, 'done' => 0, 'author' => $_SESSION['admin_name'] ?? 'Yönetici', 'created_at' => now()]);
    update('customers', (int) $c['id'], ['updated_at' => now()]);
    flash('success', $remind ? 'Not ve hatırlatma eklendi.' : 'Not eklendi.');
    redirect('/yonetim/musteri/' . $c['id']);
});
route('POST', '/yonetim/not/{id}/tamam', function ($id) {
    require_admin(); csrf_check();
    $n = row('SELECT * FROM crm_notes WHERE id = ?', [(int) $id]);
    if ($n) q('UPDATE crm_notes SET done = 1 - done WHERE id = ?', [$n['id']]);
    $back = post('back', 200);
    redirect(str_starts_with($back, '/yonetim/') ? $back : '/yonetim/musteri/' . ($n['customer_id'] ?? ''));
});
route('POST', '/yonetim/not/{id}/sil', function ($id) {
    require_admin(); csrf_check();
    $n = row('SELECT * FROM crm_notes WHERE id = ?', [(int) $id]);
    if ($n) q('DELETE FROM crm_notes WHERE id = ?', [$n['id']]);
    redirect('/yonetim/musteri/' . ($n['customer_id'] ?? ''));
});

route('GET', '/yonetim/hatirlatmalar', function () {
    require_admin();
    $show = get('goster') === 'tamam' ? 1 : 0;
    $items = rows("SELECT n.*, c.name, c.phone FROM crm_notes n JOIN customers c ON c.id = n.customer_id
                   WHERE n.remind_at IS NOT NULL AND n.remind_at <> '' AND n.done = ? ORDER BY " . ($show ? 'n.remind_at DESC LIMIT 200' : 'n.remind_at'), [$show]);
    admin_render('reminders', compact('items', 'show') + ['title' => 'Hatırlatmalar']);
});

/* ---------- Ön muhasebe ---------- */

function ledger_month(): string { $m = get('ay'); return preg_match('/^\d{4}-\d{2}$/', $m) ? $m : date('Y-m'); }

function ledger_filter(): array
{
    $m = ledger_month(); $w = ["strftime('%Y-%m', l.entry_date) = ?"]; $p = [$m];
    if (get('ay') === 'tumu') { $w = ['1=1']; $p = []; }
    if (array_key_exists(get('tur'), ledger_kinds())) { $w[] = 'l.kind = ?'; $p[] = get('tur'); }
    if (get('kategori') !== '') { $w[] = 'l.category = ?'; $p[] = get('kategori'); }
    if (get('q') !== '') { $w[] = '(l.description LIKE ? OR l.doc_no LIKE ? OR c.name LIKE ?)'; $like = '%' . get('q') . '%'; array_push($p, $like, $like, $like); }
    return ['SELECT l.*, c.name customer_name FROM ledger l LEFT JOIN customers c ON c.id = l.customer_id WHERE ' . implode(' AND ', $w) . ' ORDER BY l.entry_date DESC, l.id DESC', $p];
}

route('GET', '/yonetim/muhasebe', function () {
    require_admin(); crm_sync();
    $m = ledger_month();
    [$sql, $p] = ledger_filter();
    $entries = rows($sql, $p);
    $sum = fn(string $kind, string $ym) => (float) val("SELECT COALESCE(SUM(amount),0) FROM ledger WHERE kind = ? AND strftime('%Y-%m', entry_date) = ?", [$kind, $ym]);
    $kpi = ['gelir' => $sum('gelir', $m), 'gider' => $sum('gider', $m), 'receivable' => open_receivables(),
            'unpaid_orders' => (float) val("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status <> 'odendi' AND status NOT IN ('iptal','iade')")];
    $kpi['net'] = $kpi['gelir'] - $kpi['gider'];
    $byCat = rows("SELECT kind, category, SUM(amount) total, COUNT(*) n FROM ledger WHERE strftime('%Y-%m', entry_date) = ? AND kind IN ('gelir','gider') GROUP BY kind, category ORDER BY kind, total DESC", [$m]);
    $months = rows("SELECT strftime('%Y-%m', entry_date) ym, SUM(CASE WHEN kind='gelir' THEN amount ELSE 0 END) gelir, SUM(CASE WHEN kind='gider' THEN amount ELSE 0 END) gider FROM ledger GROUP BY ym ORDER BY ym DESC LIMIT 12");
    $debtors = rows("SELECT * FROM (SELECT c.id, c.name, c.phone,
          (SELECT COALESCE(SUM(total),0) FROM orders o WHERE o.customer_id = c.id AND o.status NOT IN ('iptal','iade'))
          + (SELECT COALESCE(SUM(amount),0) FROM ledger l WHERE l.customer_id = c.id AND l.kind = 'borc')
          - (SELECT COALESCE(SUM(CASE WHEN kind='gelir' THEN amount WHEN kind='gider' AND category='Satış iadesi' THEN -amount ELSE 0 END),0) FROM ledger l WHERE l.customer_id = c.id) balance
        FROM customers c) WHERE balance > 0.009 ORDER BY balance DESC LIMIT 10");
    $customers = rows('SELECT id, name, phone FROM customers ORDER BY name COLLATE NOCASE LIMIT 1000');
    admin_render('ledger', compact('m', 'entries', 'kpi', 'byCat', 'months', 'debtors', 'customers') + ['title' => 'Ön muhasebe']);
});

route('GET', '/yonetim/muhasebe.csv', function () {
    require_admin(); crm_sync();
    [$sql, $p] = ledger_filter();
    $lines = array_map(fn($l) => [$l['entry_date'], ledger_kinds()[$l['kind']] ?? $l['kind'], $l['category'], number_format((float) $l['amount'], 2, ',', ''), ledger_methods()[$l['method']] ?? $l['method'], $l['customer_name'], $l['doc_no'], $l['description'], $l['auto'] ? 'Otomatik' : 'Manuel'], rows($sql, $p));
    csv_out('muhasebe-' . (get('ay') === 'tumu' ? 'tumu' : ledger_month()) . '.csv', ['Tarih', 'Tür', 'Kategori', 'Tutar', 'Ödeme şekli', 'Müşteri', 'Belge no', 'Açıklama', 'Kaynak'], $lines);
});

function ledger_form_data(): ?array
{
    $kind = array_key_exists(post('kind'), ledger_kinds()) ? post('kind') : null;
    $amount = parse_amount(post('amount', 30));
    $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', post('entry_date')) ? post('entry_date') : date('Y-m-d');
    if (!$kind || $amount <= 0) return null;
    $cat = post('category', 80);
    if ($cat === '') $cat = ledger_categories()[$kind][0];
    $cid = (int) post('customer_id');
    if ($cid && !row('SELECT id FROM customers WHERE id = ?', [$cid])) $cid = 0;
    return ['entry_date' => $date, 'kind' => $kind, 'category' => $cat, 'amount' => $amount,
        'method' => array_key_exists(post('method'), ledger_methods()) ? post('method') : 'nakit', 'customer_id' => $cid ?: null,
        'description' => post('description', 500) ?: null, 'doc_no' => post('doc_no', 60) ?: null, 'updated_at' => now()];
}
function ledger_back(string $fallback): string
{
    $b = post('back', 200);
    return str_starts_with($b, '/yonetim/') ? $b : $fallback;
}

route('POST', '/yonetim/muhasebe/kayit', function () {
    require_admin(); csrf_check();
    $d = ledger_form_data();
    if (!$d) { flash('error', 'Tür ve sıfırdan büyük bir tutar girin.'); redirect(ledger_back('/yonetim/muhasebe')); }
    insert('ledger', $d + ['created_at' => now()]);
    if ($d['customer_id']) update('customers', (int) $d['customer_id'], ['updated_at' => now()]);
    flash('success', (ledger_kinds()[$d['kind']] ?? 'Kayıt') . ' kaydedildi: ' . money($d['amount']));
    redirect(ledger_back('/yonetim/muhasebe?ay=' . substr($d['entry_date'], 0, 7)));
});
route('GET', '/yonetim/muhasebe/kayit/{id}', function ($id) {
    require_admin();
    $l = row('SELECT * FROM ledger WHERE id = ?', [(int) $id]);
    if (!$l) redirect('/yonetim/muhasebe');
    $customers = rows('SELECT id, name, phone FROM customers ORDER BY name COLLATE NOCASE LIMIT 1000');
    $order = $l['order_id'] ? row('SELECT id, order_no FROM orders WHERE id = ?', [$l['order_id']]) : null;
    admin_render('ledger_entry', compact('l', 'customers', 'order') + ['title' => 'Muhasebe kaydı']);
});
route('POST', '/yonetim/muhasebe/kayit/{id}', function ($id) {
    require_admin(); csrf_check();
    $l = row('SELECT * FROM ledger WHERE id = ?', [(int) $id]);
    if (!$l) redirect('/yonetim/muhasebe');
    $d = ledger_form_data();
    if (!$d) { flash('error', 'Tür ve sıfırdan büyük bir tutar girin.'); redirect('/yonetim/muhasebe/kayit/' . $l['id']); }
    if ($l['auto']) { $d['kind'] = $l['kind']; $d['customer_id'] = $l['customer_id']; }
    update('ledger', (int) $l['id'], $d);
    flash('success', 'Kayıt güncellendi.');
    redirect('/yonetim/muhasebe?ay=' . substr($d['entry_date'], 0, 7));
});
route('POST', '/yonetim/muhasebe/kayit/{id}/sil', function ($id) {
    require_admin(); csrf_check();
    $l = row('SELECT * FROM ledger WHERE id = ?', [(int) $id]);
    if (!$l) redirect('/yonetim/muhasebe');
    if ($l['auto']) { flash('error', 'Otomatik kayıtlar silinemez; siparişin durumunu değiştirin ya da tutarı düzeltin.'); redirect('/yonetim/muhasebe/kayit/' . $l['id']); }
    q('DELETE FROM ledger WHERE id = ?', [$l['id']]);
    flash('success', 'Kayıt silindi.');
    redirect('/yonetim/muhasebe?ay=' . substr((string) $l['entry_date'], 0, 7));
});
