<?php $cur = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$badge = fn($sql) => (int) val($sql);
$nc = $badge("SELECT COUNT(*) FROM custom_requests WHERE status='yeni'"); $nd = $badge("SELECT COUNT(*) FROM design_requests WHERE status='yeni'"); $nm = $badge("SELECT COUNT(*) FROM messages WHERE status='yeni'"); $no = $badge("SELECT COUNT(*) FROM orders WHERE status IN ('odeme_bekleniyor','odendi')"); $nr = due_reminders_count();
$nav = [['/yonetim', 'Özet', 0], ['/yonetim/siparisler', 'Siparişler', $no], ['/yonetim/musteriler', 'Müşteriler (CRM)', $nr], ['/yonetim/muhasebe', 'Ön muhasebe', 0], ['/yonetim/urunler', 'Ürünler', 0], ['/yonetim/ozel-olcu', 'Özel ölçü', $nc], ['/yonetim/ic-mimarlik', 'İç mimarlık', $nd], ['/yonetim/mesajlar', 'Mesajlar', $nm], ['/yonetim/kuponlar', 'Kuponlar & bülten', 0], ['/yonetim/rapor', 'Rapor & komisyon', 0], ['/yonetim/ayarlar', 'Ayarlar', 0]]; ?>
<!doctype html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title><?= e($seo['title']) ?></title>
<link rel="icon" href="/assets/img/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime(ROOT . '/assets/css/style.css') ?>">
<link rel="stylesheet" href="/assets/css/admin.css?v=<?= @filemtime(ROOT . '/assets/css/admin.css') ?>">
</head><body class="adm">
<aside class="adm-side" data-side>
  <a class="adm-logo" href="/yonetim"><?= e(setting('site_name')) ?><small>Yönetim paneli</small></a>
  <nav><?php foreach ($nav as [$href, $label, $n]): ?><a href="<?= $href ?>" class="<?= ($cur === $href || ($href !== '/yonetim' && str_starts_with($cur, $href)) || ($href === '/yonetim/musteriler' && (str_starts_with($cur, '/yonetim/musteri') || $cur === '/yonetim/hatirlatmalar'))) ? 'on' : '' ?>"><?= e($label) ?><?php if ($n): ?><span><?= $n ?></span><?php endif; ?></a><?php endforeach; ?></nav>
  <div class="adm-side-foot"><a href="/" target="_blank">Siteyi görüntüle ↗</a><form method="post" action="/yonetim/cikis"><?= csrf_field() ?><button class="link">Çıkış yap</button></form></div>
</aside>
<div class="adm-main">
  <header class="adm-top"><button class="adm-burger" onclick="document.querySelector('[data-side]').classList.toggle('open')" aria-label="Menü">☰</button><h1><?= e($title ?? 'Yönetim') ?></h1><span class="muted small"><?= e($_SESSION['admin_name'] ?? '') ?></span></header>
  <?php if (setting('payment_test_mode') === '1'): ?><div class="flash flash-info small" style="margin:0 0 16px">Ödeme test modunda. Gerçek tahsilat için sanal POS (iyzico, PayTR vb.) entegrasyonu yapılıp Ayarlar'dan test modu kapatılmalı.</div><?php endif; ?>
  <?php foreach (flashes() as [$t, $m]): ?><div class="flash flash-<?= e($t) ?>"><?= e($m) ?></div><?php endforeach; ?>
  <?= $content ?>
</div>
<script>
document.querySelectorAll('[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault();}));
</script>
<script src="/assets/js/admin.js?v=<?= @filemtime(ROOT . '/assets/js/admin.js') ?>" defer></script>
</body></html>
