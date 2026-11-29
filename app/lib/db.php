<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . DATA . '/iranhali.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA journal_mode = WAL');
    $pdo->exec('PRAGMA busy_timeout = 5000');
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}
function row(string $sql, array $p = []): ?array { $r = q($sql, $p)->fetch(); return $r ?: null; }
function rows(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function val(string $sql, array $p = []) { return q($sql, $p)->fetchColumn(); }

function insert(string $table, array $data): int
{
    $cols = array_keys($data);
    $sql = "INSERT INTO $table (" . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
    q($sql, array_values($data));
    return (int) db()->lastInsertId();
}
function update(string $table, int $id, array $data): void
{
    $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($data)));
    q("UPDATE $table SET $set WHERE id = ?", [...array_values($data), $id]);
}

function db_migrate(): void
{
    $v = (int) db()->query('PRAGMA user_version')->fetchColumn();
    if ($v < 1) {
    db()->exec(<<<SQL
CREATE TABLE IF NOT EXISTS admins (id INTEGER PRIMARY KEY AUTOINCREMENT, email TEXT UNIQUE NOT NULL, name TEXT, password_hash TEXT NOT NULL, created_at TEXT);
CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY, v TEXT);
CREATE TABLE IF NOT EXISTS products (
  id INTEGER PRIMARY KEY AUTOINCREMENT, slug TEXT UNIQUE NOT NULL, title TEXT NOT NULL, origin TEXT, material TEXT,
  knot_density INTEGER DEFAULT 0, raj TEXT, width_cm INTEGER, length_cm INTEGER, shape TEXT, color TEXT, age TEXT, year INTEGER,
  pile TEXT, weight REAL, price REAL NOT NULL, old_price REAL, stock INTEGER DEFAULT 1, featured INTEGER DEFAULT 0,
  status TEXT DEFAULT 'active', description TEXT, images TEXT DEFAULT '[]', views INTEGER DEFAULT 0, created_at TEXT, updated_at TEXT);
CREATE INDEX IF NOT EXISTS idx_products_origin ON products(origin);
CREATE TABLE IF NOT EXISTS orders (
  id INTEGER PRIMARY KEY AUTOINCREMENT, order_no TEXT UNIQUE, status TEXT, payment_method TEXT, payment_status TEXT,
  customer_name TEXT, email TEXT, phone TEXT, city TEXT, district TEXT, address TEXT, postal_code TEXT,
  invoice_type TEXT, tc_no TEXT, company TEXT, tax_office TEXT, tax_no TEXT, note TEXT,
  subtotal REAL, discount REAL DEFAULT 0, coupon TEXT, shipping REAL DEFAULT 0, total REAL,
  card_last4 TEXT, tracking_no TEXT, cargo_company TEXT, admin_note TEXT, custom_request_id INTEGER,
  created_at TEXT, updated_at TEXT);
CREATE TABLE IF NOT EXISTS order_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT, order_id INTEGER REFERENCES orders(id) ON DELETE CASCADE, product_id INTEGER,
  title TEXT, details TEXT, qty INTEGER, price REAL);
CREATE TABLE IF NOT EXISTS custom_requests (
  id INTEGER PRIMARY KEY AUTOINCREMENT, ref TEXT UNIQUE, token TEXT UNIQUE, quality_key TEXT, quality_name TEXT,
  width_cm INTEGER, length_cm INTEGER, shape TEXT, color_pref TEXT, design_pref TEXT, notes TEXT, estimate REAL,
  name TEXT, phone TEXT, email TEXT, city TEXT, photos TEXT DEFAULT '[]', status TEXT DEFAULT 'yeni',
  offer_price REAL, offer_days INTEGER, offer_note TEXT, order_id INTEGER, admin_note TEXT, created_at TEXT, updated_at TEXT);
CREATE TABLE IF NOT EXISTS design_requests (
  id INTEGER PRIMARY KEY AUTOINCREMENT, ref TEXT UNIQUE, package TEXT, room_type TEXT, room_width REAL, room_length REAL,
  style TEXT, budget TEXT, meeting_type TEXT, preferred_date TEXT, preferred_time TEXT, address TEXT, notes TEXT,
  name TEXT, phone TEXT, email TEXT, city TEXT, photos TEXT DEFAULT '[]', status TEXT DEFAULT 'yeni', admin_note TEXT,
  appointment_at TEXT, created_at TEXT, updated_at TEXT);
CREATE TABLE IF NOT EXISTS messages (
  id INTEGER PRIMARY KEY AUTOINCREMENT, type TEXT, product_id INTEGER, name TEXT, phone TEXT, email TEXT, subject TEXT,
  body TEXT, photos TEXT DEFAULT '[]', status TEXT DEFAULT 'yeni', created_at TEXT);
CREATE TABLE IF NOT EXISTS coupons (id INTEGER PRIMARY KEY AUTOINCREMENT, code TEXT UNIQUE, percent REAL, active INTEGER DEFAULT 1, created_at TEXT);
CREATE TABLE IF NOT EXISTS newsletter (id INTEGER PRIMARY KEY AUTOINCREMENT, email TEXT UNIQUE, created_at TEXT);
SQL);
    seed();
    db()->exec('PRAGMA user_version = 1');
    }
    if ($v < 2) {
        db()->exec(<<<SQL
CREATE TABLE IF NOT EXISTS customers (
  id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT, phone_key TEXT, email TEXT, email_key TEXT, city TEXT,
  address TEXT, company TEXT, tax_no TEXT, tags TEXT DEFAULT '', source TEXT, notes TEXT, created_at TEXT, updated_at TEXT);
CREATE INDEX IF NOT EXISTS idx_customers_phone ON customers(phone_key);
CREATE INDEX IF NOT EXISTS idx_customers_email ON customers(email_key);
CREATE TABLE IF NOT EXISTS crm_notes (
  id INTEGER PRIMARY KEY AUTOINCREMENT, customer_id INTEGER REFERENCES customers(id) ON DELETE CASCADE, kind TEXT, body TEXT,
  remind_at TEXT, done INTEGER DEFAULT 0, author TEXT, created_at TEXT);
CREATE INDEX IF NOT EXISTS idx_notes_customer ON crm_notes(customer_id);
CREATE TABLE IF NOT EXISTS ledger (
  id INTEGER PRIMARY KEY AUTOINCREMENT, entry_date TEXT, kind TEXT, category TEXT, amount REAL, method TEXT,
  customer_id INTEGER, order_id INTEGER, auto TEXT, description TEXT, doc_no TEXT, created_at TEXT, updated_at TEXT);
CREATE UNIQUE INDEX IF NOT EXISTS idx_ledger_auto ON ledger(auto) WHERE auto IS NOT NULL;
CREATE INDEX IF NOT EXISTS idx_ledger_date ON ledger(entry_date);
CREATE INDEX IF NOT EXISTS idx_ledger_customer ON ledger(customer_id);
SQL);
        foreach (['orders', 'custom_requests', 'design_requests', 'messages'] as $t) {
            $cols = array_column(rows("PRAGMA table_info($t)"), 'name');
            if (!in_array('customer_id', $cols, true)) db()->exec("ALTER TABLE $t ADD COLUMN customer_id INTEGER");
        }
        db()->exec('PRAGMA user_version = 2');
    }
}

function default_settings(): array
{
    return [
        'site_name' => 'İran Halı',
        'tagline' => 'Orijinal El Dokuma İran Halıları',
        'phone' => '+90 212 000 00 00',
        'whatsapp' => '905000000000',
        'email' => 'info@iranhali.com',
        'notify_email' => '',
        'address' => 'Kapalıçarşı, Fatih / İstanbul',
        'working_hours' => 'Pazartesi – Cumartesi 10:00 – 19:00',
        'instagram' => 'https://instagram.com/',
        'bank_name' => 'Örnek Bankası',
        'bank_holder' => 'İran Halı Ticaret Ltd. Şti.',
        'iban' => 'TR00 0000 0000 0000 0000 0000 00',
        'shipping_fee' => '750',
        'free_shipping_over' => '20000',
        'payment_test_mode' => '1',
        'commission_rate' => '15',
        'design_onsite_fee' => '2500',
        'company_title' => 'İran Halı Ticaret Ltd. Şti.',
        'mersis' => '0000000000000000',
        'custom_pricing' => json_encode(default_custom_pricing(), JSON_UNESCAPED_UNICODE),
    ];
}

function default_custom_pricing(): array
{
    return [
        ['key' => 'tebriz40', 'name' => 'Tebriz 40 Raj – Yün', 'per_m2' => 17500, 'days' => '90–120'],
        ['key' => 'tebriz50', 'name' => 'Tebriz 50 Raj – Yün + İpek', 'per_m2' => 32000, 'days' => '120–180'],
        ['key' => 'kasan', 'name' => 'Kaşan Klasik – Yün', 'per_m2' => 15000, 'days' => '90–120'],
        ['key' => 'nain', 'name' => 'Nain 9 La – Yün + İpek', 'per_m2' => 28000, 'days' => '120–180'],
        ['key' => 'isfahan', 'name' => 'İsfahan – İpek Çözgü', 'per_m2' => 45000, 'days' => '150–240'],
        ['key' => 'kum', 'name' => 'Kum – Saf İpek', 'per_m2' => 65000, 'days' => '180–270'],
        ['key' => 'heriz', 'name' => 'Heriz – Geometrik Yün', 'per_m2' => 12500, 'days' => '60–90'],
        ['key' => 'gabbeh', 'name' => 'Gabbeh – Doğal Boya Yün', 'per_m2' => 9000, 'days' => '45–75'],
        ['key' => 'kilim', 'name' => 'Kilim – Düz Dokuma', 'per_m2' => 5500, 'days' => '30–45'],
    ];
}

function seed(): void
{
    $now = date('Y-m-d H:i:s');
    foreach (default_settings() as $k => $v) q('INSERT OR IGNORE INTO settings (k, v) VALUES (?, ?)', [$k, $v]);
    // Initial admin. Change the password from Yönetim > Ayarlar after first login.
    q('INSERT OR IGNORE INTO admins (email, name, password_hash, created_at) VALUES (?, ?, ?, ?)', [
        'admin@iranhali.com', 'Yönetici', '$2y$10$MxKpffq0O6aeb6ZOY9TaM.nJRTRJutyANJyfs4CWkReziKvPxrgAa', $now,
    ]);
    q("INSERT OR IGNORE INTO coupons (code, percent, active, created_at) VALUES ('HOSGELDIN5', 5, 1, ?)", [$now]);
    $file = APP . '/data/products.json';
    if (!file_exists($file)) return;
    $products = json_decode(file_get_contents($file), true);
    $i = 0;
    foreach ($products as $p) {
        $imgs = [];
        for ($n = 1; $n <= 4; $n++) if (file_exists(ROOT . "/assets/img/products/{$p['slug']}-$n.jpg")) $imgs[] = "/assets/img/products/{$p['slug']}-$n.jpg";
        $ts = date('Y-m-d H:i:s', time() - ($i++ * 3600 * 7));
        q('INSERT OR IGNORE INTO products (slug,title,origin,material,knot_density,raj,width_cm,length_cm,shape,color,age,year,pile,weight,price,old_price,stock,featured,status,description,images,created_at,updated_at)
           VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
            $p['slug'], $p['title'], $p['origin'], $p['material'], $p['knot_density'], $p['raj'], $p['w'], $p['h'], $p['shape'], $p['color'],
            $p['age'], $p['year'], $p['pile'], $p['weight'], $p['price'], $p['old_price'], 1, $p['featured'], 'active', $p['description'],
            json_encode($imgs), $ts, $ts,
        ]);
    }
}
