<?php
declare(strict_types=1);

/* ---------- CRM: customers, notes, reminders ---------- */

function phone_key(?string $p): ?string
{
    $d = preg_replace('/\D/', '', (string) $p);
    return strlen($d) >= 10 ? substr($d, -10) : null;
}
function email_key(?string $e): ?string
{
    $e = mb_strtolower(trim((string) $e));
    return filter_var($e, FILTER_VALIDATE_EMAIL) ? $e : null;
}

function crm_note_kinds(): array
{
    return ['not' => 'Not', 'arama' => 'Telefon görüşmesi', 'whatsapp' => 'WhatsApp', 'ziyaret' => 'Mağaza / ev ziyareti', 'teklif' => 'Teklif', 'sikayet' => 'Şikâyet / talep'];
}
function crm_sources(): array
{
    return ['orders' => 'Online sipariş', 'custom_requests' => 'Özel ölçü talebi', 'design_requests' => 'İç mimarlık talebi', 'messages' => 'İletişim formu', 'manuel' => 'Mağaza / manuel'];
}

/** Find a customer by phone or e-mail, or create one; fills in blanks on an existing match. */
function customer_match(string $name, ?string $phone, ?string $email, ?string $city, string $source): int
{
    $pk = phone_key($phone); $ek = email_key($email);
    $c = null;
    if ($pk) $c = row('SELECT * FROM customers WHERE phone_key = ? ORDER BY id LIMIT 1', [$pk]);
    if (!$c && $ek) $c = row('SELECT * FROM customers WHERE email_key = ? ORDER BY id LIMIT 1', [$ek]);
    if ($c) {
        $fill = [];
        if (!$c['phone'] && $phone) { $fill['phone'] = $phone; $fill['phone_key'] = $pk; }
        if (!$c['email'] && $ek) { $fill['email'] = $email; $fill['email_key'] = $ek; }
        if (!$c['city'] && $city) $fill['city'] = $city;
        if (!$c['name'] && $name) $fill['name'] = $name;
        if ($fill) update('customers', (int) $c['id'], $fill + ['updated_at' => now()]);
        return (int) $c['id'];
    }
    return insert('customers', ['name' => $name ?: 'İsimsiz müşteri', 'phone' => $phone ?: null, 'phone_key' => $pk, 'email' => $ek ? $email : null, 'email_key' => $ek,
        'city' => $city ?: null, 'source' => $source, 'tags' => '', 'created_at' => now(), 'updated_at' => now()]);
}

/** Links every order, request and message that has no customer yet. Cheap enough to run on each CRM page view. */
function crm_link_all(): void
{
    $map = ['orders' => 'customer_name', 'custom_requests' => 'name', 'design_requests' => 'name', 'messages' => 'name'];
    foreach ($map as $t => $nameCol) {
        $city = $t === 'messages' ? 'NULL' : 'city';
        foreach (rows("SELECT id, $nameCol AS n, phone, email, $city AS city FROM $t WHERE customer_id IS NULL ORDER BY id LIMIT 500") as $r) {
            if (!phone_key($r['phone']) && !email_key($r['email'])) { q("UPDATE $t SET customer_id = 0 WHERE id = ?", [$r['id']]); continue; }
            $cid = customer_match((string) $r['n'], $r['phone'], $r['email'], $r['city'], $t);
            q("UPDATE $t SET customer_id = ? WHERE id = ?", [$cid, $r['id']]);
        }
    }
}

/* ---------- Ledger (gelir / gider / borç) ---------- */

function ledger_kinds(): array { return ['gelir' => 'Gelir', 'gider' => 'Gider', 'borc' => 'Borç kaydı (veresiye)']; }
function ledger_categories(): array
{
    return [
        'gelir' => ['Halı satışı', 'Cari tahsilat', 'Özel ölçü satışı', 'Özel ölçü kapora', 'Yıkama & tamir', 'İç mimarlık hizmeti', 'Diğer gelir'],
        'gider' => ['Halı alımı (tedarik)', 'Kargo & sigorta', 'Komisyon', 'Kira', 'Personel', 'Reklam & pazarlama', 'Vergi & SGK', 'Fatura (elektrik, internet…)', 'Satış iadesi', 'Diğer gider'],
        'borc' => ['Veresiye satış', 'Hizmet bedeli', 'Diğer borç'],
    ];
}
function ledger_methods(): array { return ['nakit' => 'Nakit', 'kart' => 'Kredi kartı', 'havale' => 'Havale / EFT', 'cek' => 'Çek / senet', 'diger' => 'Diğer']; }

/** Creates the automatic income entry for paid orders and a refund entry for cancelled/returned paid orders. */
function ledger_sync(): void
{
    foreach (rows("SELECT o.* FROM orders o WHERE o.payment_status = 'odendi' AND NOT EXISTS (SELECT 1 FROM ledger l WHERE l.auto = 'order:' || o.id) LIMIT 500") as $o) {
        insert('ledger', ['entry_date' => substr((string) ($o['updated_at'] ?: $o['created_at']), 0, 10), 'kind' => 'gelir',
            'category' => $o['custom_request_id'] ? 'Özel ölçü satışı' : 'Halı satışı', 'amount' => (float) $o['total'],
            'method' => ['kart' => 'kart', 'havale' => 'havale', 'magaza' => 'nakit'][$o['payment_method']] ?? 'diger',
            'customer_id' => $o['customer_id'] ?: null, 'order_id' => (int) $o['id'], 'auto' => 'order:' . $o['id'],
            'description' => 'Sipariş ödemesi (otomatik)', 'doc_no' => $o['order_no'], 'created_at' => now(), 'updated_at' => now()]);
    }
    foreach (rows("SELECT o.*, l.amount paid FROM orders o JOIN ledger l ON l.auto = 'order:' || o.id
                   WHERE (o.status IN ('iptal','iade') OR o.payment_status = 'iade') AND NOT EXISTS (SELECT 1 FROM ledger r WHERE r.auto = 'refund:' || o.id) LIMIT 500") as $o) {
        insert('ledger', ['entry_date' => substr((string) $o['updated_at'], 0, 10) ?: date('Y-m-d'), 'kind' => 'gider', 'category' => 'Satış iadesi',
            'amount' => (float) $o['paid'], 'method' => 'diger', 'customer_id' => $o['customer_id'] ?: null, 'order_id' => (int) $o['id'],
            'auto' => 'refund:' . $o['id'], 'description' => 'Sipariş iptali / iadesi (otomatik)', 'doc_no' => $o['order_no'], 'created_at' => now(), 'updated_at' => now()]);
    }
    q('UPDATE ledger SET customer_id = (SELECT customer_id FROM orders WHERE orders.id = ledger.order_id) WHERE order_id IS NOT NULL AND (customer_id IS NULL OR customer_id = 0)');
}

function crm_sync(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    crm_link_all();
    ledger_sync();
}

/** Cari hesap: borç = siparişler (iptal/iade hariç) + borç kayıtları; ödenen = gelir kayıtları − iadeler. */
function customer_balance(int $cid): array
{
    $orders = (float) val("SELECT COALESCE(SUM(total),0) FROM orders WHERE customer_id = ? AND status NOT IN ('iptal','iade')", [$cid]);
    $debts = (float) val("SELECT COALESCE(SUM(amount),0) FROM ledger WHERE customer_id = ? AND kind = 'borc'", [$cid]);
    $paid = (float) val("SELECT COALESCE(SUM(CASE WHEN kind='gelir' THEN amount WHEN kind='gider' AND category='Satış iadesi' THEN -amount ELSE 0 END),0) FROM ledger WHERE customer_id = ?", [$cid]);
    return ['charged' => $orders + $debts, 'paid' => $paid, 'balance' => round($orders + $debts - $paid, 2)];
}

/** Total open receivables across all customers (only positive balances). */
function open_receivables(): float
{
    return (float) val("SELECT COALESCE(SUM(b),0) FROM (
        SELECT c.id, (SELECT COALESCE(SUM(total),0) FROM orders o WHERE o.customer_id = c.id AND o.status NOT IN ('iptal','iade'))
          + (SELECT COALESCE(SUM(amount),0) FROM ledger l WHERE l.customer_id = c.id AND l.kind = 'borc')
          - (SELECT COALESCE(SUM(CASE WHEN kind='gelir' THEN amount WHEN kind='gider' AND category='Satış iadesi' THEN -amount ELSE 0 END),0) FROM ledger l WHERE l.customer_id = c.id) b
        FROM customers c) WHERE b > 0.009");
}

function due_reminders_count(): int
{
    return (int) val("SELECT COUNT(*) FROM crm_notes WHERE done = 0 AND remind_at IS NOT NULL AND remind_at <> '' AND date(remind_at) <= date('now','localtime')");
}

function parse_amount(string $s): float
{
    $s = trim(str_replace([' ', '₺', 'TL'], '', $s));
    if (preg_match('/^\d{1,3}(\.\d{3})+(,\d+)?$/', $s)) $s = str_replace('.', '', $s);
    return round((float) str_replace(',', '.', $s), 2);
}

function customer_tags(array $c): array { return array_values(array_filter(array_map('trim', explode(',', (string) $c['tags'])))); }

/** Everything that happened with a customer, newest first. */
function customer_timeline(int $cid): array
{
    $t = [];
    foreach (rows('SELECT * FROM orders WHERE customer_id = ?', [$cid]) as $r)
        $t[] = ['at' => $r['created_at'], 'type' => 'Sipariş', 'title' => $r['order_no'] . ' · ' . money($r['total']), 'meta' => status_label((string) $r['status']) . ' · ' . payment_label($r['payment_method']), 'url' => '/yonetim/siparis/' . $r['id'], 'status' => $r['status']];
    foreach (rows('SELECT * FROM custom_requests WHERE customer_id = ?', [$cid]) as $r)
        $t[] = ['at' => $r['created_at'], 'type' => 'Özel ölçü', 'title' => $r['ref'] . ' · ' . custom_size_text($r), 'meta' => $r['quality_name'] . ' · ' . status_label((string) $r['status']), 'url' => '/yonetim/ozel-olcu/' . $r['id'], 'status' => $r['status']];
    foreach (rows('SELECT * FROM design_requests WHERE customer_id = ?', [$cid]) as $r)
        $t[] = ['at' => $r['created_at'], 'type' => 'İç mimarlık', 'title' => $r['ref'] . ' · ' . (design_packages()[$r['package']][0] ?? $r['package']), 'meta' => status_label((string) $r['status']), 'url' => '/yonetim/ic-mimarlik/' . $r['id'], 'status' => $r['status']];
    foreach (rows('SELECT * FROM messages WHERE customer_id = ?', [$cid]) as $r)
        $t[] = ['at' => $r['created_at'], 'type' => 'Mesaj', 'title' => $r['subject'] ?: 'İletişim formu', 'meta' => mb_strimwidth((string) $r['body'], 0, 140, '…'), 'url' => '/yonetim/mesajlar', 'status' => $r['status']];
    foreach (rows('SELECT * FROM ledger WHERE customer_id = ?', [$cid]) as $r)
        $t[] = ['at' => $r['entry_date'] . ' 00:00:00', 'type' => ledger_kinds()[$r['kind']] ?? $r['kind'], 'title' => money($r['amount']) . ' · ' . $r['category'], 'meta' => trim((ledger_methods()[$r['method']] ?? '') . ' ' . ($r['doc_no'] ? '· ' . $r['doc_no'] : '')), 'url' => '/yonetim/muhasebe/kayit/' . $r['id'], 'status' => $r['kind']];
    foreach (rows('SELECT * FROM crm_notes WHERE customer_id = ?', [$cid]) as $r)
        $t[] = ['at' => $r['created_at'], 'type' => crm_note_kinds()[$r['kind']] ?? 'Not', 'title' => '', 'meta' => '', 'note' => $r, 'status' => 'note'];
    usort($t, fn($a, $b) => strcmp((string) $b['at'], (string) $a['at']));
    return $t;
}

function csv_out(string $filename, array $head, iterable $lines): never
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $head, ';');
    foreach ($lines as $l) fputcsv($out, $l, ';');
    exit;
}
