<?php $seo = $seo ?? seo(); $cc = cart_count(); $fc = count(favorites()); $cur = strtok($_SERVER['REQUEST_URI'] ?? '/', '?'); ?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($seo['title']) ?></title>
<meta name="description" content="<?= e($seo['description']) ?>">
<?php if ($seo['noindex']): ?><meta name="robots" content="noindex, follow"><?php endif; ?>
<link rel="canonical" href="<?= e(abs_url($seo['canonical'])) ?>">
<meta property="og:type" content="<?= e($seo['type']) ?>">
<meta property="og:title" content="<?= e($seo['title']) ?>">
<meta property="og:description" content="<?= e($seo['description']) ?>">
<meta property="og:image" content="<?= e(abs_url($seo['image'])) ?>">
<meta property="og:url" content="<?= e(abs_url($seo['canonical'])) ?>">
<meta property="og:locale" content="tr_TR">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#5b1a1f">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime(ROOT . '/assets/css/style.css') ?>">
<?php if ($seo['jsonld']): ?><script type="application/ld+json"><?= json_encode($seo['jsonld'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script><?php endif; ?>
</head>
<body>
<a class="skip" href="#main">İçeriğe geç</a>
<?php if (setting('payment_test_mode') === '1'): ?>
<div class="testbar"><b>TEST MODU</b><span class="hide-sm">: Bu sitede gerçek ödeme alınmaz. Kart ödemesini <b>4242 4242 4242 4242</b> ile deneyebilirsiniz.</span><span class="show-sm"> · Gerçek ödeme alınmaz · Test kartı 4242 4242 4242 4242</span></div>
<?php endif; ?>
<div class="topbar">
  <div class="wrap topbar-in">
    <span>✓ Orijinallik sertifikası &nbsp;·&nbsp; ✓ Sigortalı ücretsiz kargo (<?= money(setting('free_shipping_over')) ?> üzeri) &nbsp;·&nbsp; ✓ 14 gün iade</span>
    <span class="hide-sm"><a href="tel:<?= e(preg_replace('/\s/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a> · <a href="/siparis-takip">Sipariş Takibi</a></span>
  </div>
</div>
<header class="header">
  <div class="wrap header-in">
    <button class="burger" aria-label="Menü" aria-expanded="false" data-toggle-nav><span></span><span></span><span></span></button>
    <a class="logo" href="/" aria-label="<?= e(setting('site_name')) ?> ana sayfa">
      <svg viewBox="0 0 40 40" width="36" height="36" aria-hidden="true"><rect x="4" y="2" width="32" height="36" rx="2" fill="#5b1a1f"/><rect x="8" y="6" width="24" height="28" fill="none" stroke="#c9a45c" stroke-width="1.5"/><path d="M20 10l6 10-6 10-6-10z" fill="#c9a45c"/><path d="M20 15l3 5-3 5-3-5z" fill="#5b1a1f"/></svg>
      <span><b><?= e(setting('site_name')) ?></b><small>El Dokuma Persia</small></span>
    </a>
    <form class="search" action="/halilar" method="get" role="search">
      <input type="search" name="q" placeholder="Tebriz, ipek, 200×300…" value="<?= e($_GET['q'] ?? '') ?>" aria-label="Halı ara">
      <button aria-label="Ara"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
    </form>
    <div class="hicons">
      <a href="/favoriler" class="hicon" aria-label="Favoriler"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7.5-4.6-9.5-9.3C1 8 3.5 4 7.3 4c2 0 3.6 1 4.7 2.6C13.1 5 14.7 4 16.7 4 20.5 4 23 8 21.5 11.7 19.5 16.4 12 21 12 21z"/></svg><span class="badge" data-fav-count <?= $fc ? '' : 'hidden' ?>><?= $fc ?></span></a>
      <a href="/sepet" class="hicon" aria-label="Sepet"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 7h14l-1.5 12h-11z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg><span class="badge" data-cart-count <?= $cc ? '' : 'hidden' ?>><?= $cc ?></span></a>
    </div>
  </div>
  <nav class="nav" data-nav>
    <div class="wrap nav-in">
      <div class="dd">
        <a href="/halilar" class="<?= str_starts_with($cur, '/halilar') || str_starts_with($cur, '/koleksiyon') || str_starts_with($cur, '/hali/') ? 'on' : '' ?>">İran Halıları</a>
        <div class="dd-menu">
          <?php foreach (origins() as $o): ?><a href="/koleksiyon/<?= e(slugify($o['origin'])) ?>"><?= e($o['origin']) ?> <small><?= (int) $o['c'] ?></small></a><?php endforeach; ?>
          <a href="/halilar?material[]=İpek"><b>Saf İpek Halılar</b></a>
          <a href="/halilar?shape[]=Yolluk"><b>Yolluklar</b></a>
          <a href="/halilar?sale=1"><b>İndirimdekiler</b></a>
        </div>
      </div>
      <a href="/ozel-olcu" class="<?= $cur === '/ozel-olcu' ? 'on' : '' ?>">Özel Ölçü Halı</a>
      <a href="/ic-mimarlik" class="<?= $cur === '/ic-mimarlik' ? 'on' : '' ?>">İç Mimarlık</a>
      <a href="/rehber" class="<?= str_starts_with($cur, '/rehber') ? 'on' : '' ?>">Halı Rehberi</a>
      <a href="/sayfa/hakkimizda" class="<?= $cur === '/sayfa/hakkimizda' ? 'on' : '' ?>">Hakkımızda</a>
      <a href="/iletisim" class="<?= $cur === '/iletisim' ? 'on' : '' ?>">İletişim</a>
    </div>
  </nav>
</header>

<main id="main">
<?php $fl = flashes(); if ($fl): ?><div class="wrap flashes"><?php foreach ($fl as [$t, $m]): ?><div class="flash flash-<?= e($t) ?>" role="status"><?= e($m) ?></div><?php endforeach; ?></div><?php endif; ?>
<?= $content ?>
</main>

<section class="trust">
  <div class="wrap trust-in">
    <div><b>Orijinallik Sertifikası</b><span>Her halı menşe ve kalite belgesiyle</span></div>
    <div><b>Sigortalı Gönderim</b><span>Türkiye geneli kapıya teslim</span></div>
    <div><b>14 Gün İade</b><span>Koşulsuz iade ve değişim</span></div>
    <div><b>12 Aya Varan Taksit</b><span>Tüm kredi kartlarına</span></div>
  </div>
</section>

<footer class="footer">
  <div class="wrap footer-in">
    <div>
      <div class="logo logo-light"><span><b><?= e(setting('site_name')) ?></b><small>El Dokuma Persia</small></span></div>
      <p><?= e(setting('tagline')) ?>. Tebriz'den Kum'a, İran'ın en köklü dokuma merkezlerinden seçilmiş el dokuması halılar.</p>
      <p><?= e(setting('address')) ?><br><?= e(setting('working_hours')) ?></p>
    </div>
    <div>
      <h4>Koleksiyonlar</h4>
      <?php foreach (array_slice(origins(), 0, 7) as $o): ?><a href="/koleksiyon/<?= e(slugify($o['origin'])) ?>"><?= e($o['origin']) ?> Halıları</a><?php endforeach; ?>
    </div>
    <div>
      <h4>Hizmetler</h4>
      <a href="/ozel-olcu">Özel Ölçü Halı</a><a href="/ic-mimarlik">İç Mimarlık Danışmanlığı</a><a href="/iletisim?konu=evde-deneme">Evde Deneme</a><a href="/iletisim?konu=yikama">Halı Yıkama & Tamir</a><a href="/siparis-takip">Sipariş Takibi</a><a href="/sayfa/sss">Sıkça Sorulan Sorular</a>
    </div>
    <div>
      <h4>Kurumsal</h4>
      <a href="/sayfa/hakkimizda">Hakkımızda</a><a href="/sayfa/kvkk">KVKK Aydınlatma Metni</a><a href="/sayfa/gizlilik-cerez">Gizlilik ve Çerez Politikası</a><a href="/sayfa/mesafeli-satis">Mesafeli Satış Sözleşmesi</a><a href="/sayfa/on-bilgilendirme">Ön Bilgilendirme Formu</a><a href="/sayfa/iade-degisim">İade ve Değişim</a><a href="/sayfa/kargo-teslimat">Kargo ve Teslimat</a>
    </div>
    <div id="bulten">
      <h4>Bülten</h4>
      <p>Yeni gelen halılar ve özel indirimlerden ilk siz haberdar olun.</p>
      <form action="/bulten" method="post" class="news"><?= csrf_field() ?><input type="email" name="email" placeholder="E-posta adresiniz" required aria-label="E-posta"><button class="btn btn-gold">Kaydol</button></form>
      <p class="social"><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener">Instagram</a> · <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">WhatsApp</a></p>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <span>© <?= date('Y') ?> <?= e(setting('company_title')) ?> · Tüm hakları saklıdır.</span>
    <span class="pay">VISA · Mastercard · Troy · Havale/EFT</span>
  </div>
</footer>

<a class="wa-float" href="<?= e(wa_link('Merhaba, web sitenizden yazıyorum.')) ?>" target="_blank" rel="noopener" aria-label="WhatsApp ile yazın">
  <svg viewBox="0 0 32 32" width="30" height="30" fill="#fff"><path d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.7c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.7 10.7 0 1 1 16 26.7zm5.9-8c-.3-.2-1.9-1-2.2-1-.3-.1-.5-.2-.7.2l-1 1.2c-.2.2-.4.2-.7.1a8.8 8.8 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.8s1.2 3.2 1.4 3.5c.2.2 2.4 3.7 5.8 5.1 2.2.9 3 1 4.1.8.7-.1 1.9-.8 2.2-1.5.3-.7.3-1.3.2-1.5l-.6-.4z"/></svg>
</a>

<div class="cookie" data-cookie hidden>
  <p>Sitemizde deneyiminizi iyileştirmek için zorunlu çerezler kullanıyoruz. Ayrıntılar için <a href="/sayfa/gizlilik-cerez">Çerez Politikası</a>.</p>
  <button class="btn btn-sm" data-cookie-ok>Anladım</button>
</div>
<div class="toast" data-toast hidden></div>
<script>window.CSRF = <?= json_encode(csrf_token()) ?>;</script>
<script src="/assets/js/app.js?v=<?= @filemtime(ROOT . '/assets/js/app.js') ?>" defer></script>
</body>
</html>
