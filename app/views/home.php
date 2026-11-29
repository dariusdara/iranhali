<section class="hero">
  <div class="hero-in">
    <span class="eyebrow">Tebriz · Kaşan · İsfahan · Kum · Nain</span>
    <h1>İran'ın usta ellerinden, evinize özel halılar</h1>
    <p>Her biri tek ve benzersiz, orijinallik sertifikalı el dokuması İran halıları. Hazır koleksiyondan seçin ya da mekânınıza özel ölçüde dokutun.</p>
    <div class="hero-cta">
      <a class="btn btn-gold" href="/halilar">Koleksiyonu keşfet</a>
      <a class="btn btn-light" href="/ozel-olcu">Özel ölçü fiyat hesapla</a>
    </div>
    <div class="hero-stats">
      <div><b>%100</b><span>El dokuma, orijinal</span></div>
      <div><b>11</b><span>Dokuma merkezi</span></div>
      <div><b>14 gün</b><span>Koşulsuz iade</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Menşeye göre</span><h2>Koleksiyonlar</h2></div><a href="/halilar" class="btn btn-outline btn-sm">Tümünü gör</a></div>
    <div class="grid g4 ocards">
      <?php foreach ($originCards as $o): $im = json_decode($o['images'] ?? '[]', true); ?>
      <a class="ocard" href="/koleksiyon/<?= e(slugify($o['origin'])) ?>">
        <img src="<?= e($im[1] ?? ($im[0] ?? '/assets/img/placeholder.svg')) ?>" alt="<?= e($o['origin']) ?> halısı" loading="lazy">
        <div><b><?= e($o['origin']) ?></b><span><?= (int) $o['c'] ?> halı · <?= money($o['min_price']) ?>'den</span></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Seçkiler</span><h2>Öne çıkan halılar</h2></div><p>Uzmanlarımızın bu ay seçtiği parçalar</p></div>
    <div class="grid products g4"><?php foreach ($featured as $p) partial('_card', ['p' => $p]); ?></div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Hizmetlerimiz</span><h2>Halıdan fazlası</h2></div></div>
    <div class="grid g3">
      <div class="svc"><div class="ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 21h18M5 21V5h14v16M9 9h6M9 13h6M9 17h3"/></svg></div><h3>Özel Ölçü Halı</h3><p>Mekânınızın ölçüsüne, renk paletinize ve tarzınıza göre İran'daki atölyelerimizde dokunan size özel halı. Metrekare fiyatını anında hesaplayın.</p><a class="btn btn-outline" href="/ozel-olcu">Fiyat hesapla</a></div>
      <div class="svc"><div class="ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg></div><h3>İç Mimarlık Danışmanlığı</h3><p>Odanızın fotoğraflarını gönderin, iç mimarımız mekânınıza en uygun halıları önersin. Dilerseniz yerinde keşif ve komple proje.</p><a class="btn btn-outline" href="/ic-mimarlik">Randevu al</a></div>
      <div class="svc"><div class="ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="m21 17-5-5-8 7"/></svg></div><h3>Fotoğrafla Danışın</h3><p>Elinizdeki halının veya beğendiğiniz bir desenin fotoğrafını gönderin; benzerini bulalım, değerlemesini yapalım ya da yenisini dokutalım.</p><a class="btn btn-outline" href="/iletisim">Fotoğraf gönder</a></div>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Neden biz?</span>
      <h2>Her düğümde güven</h2>
      <p>İran'ın köklü dokuma merkezleriyle doğrudan çalışıyoruz. Her halı, menşei, düğüm yoğunluğu ve malzemesiyle belgelenir; aracı olmadan, adil fiyatla kapınıza gelir.</p>
      <ul class="checks">
        <li>Orijinallik ve kalite sertifikası</li>
        <li>Satın almadan önce evde ücretsiz deneme (İstanbul içi)</li>
        <li>Sigortalı, özel ambalajlı kargo</li>
        <li>Ömür boyu profesyonel yıkama ve tamir desteği</li>
        <li>12 aya varan taksit imkânı</li>
      </ul>
      <a class="btn" href="/sayfa/hakkimizda">Hikâyemiz</a>
    </div>
    <figure class="split-img"><img src="/assets/img/products/tebriz-madalyon-250x350-4.jpg" alt="Salonda serili Tebriz halısı" width="1100" height="785"></figure>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Yeni gelenler</span><h2>Koleksiyona yeni katılanlar</h2></div><a href="/halilar?sort=new" class="btn btn-outline btn-sm">Tümü</a></div>
    <div class="grid products g4"><?php foreach ($newest as $p) partial('_card', ['p' => $p]); ?></div>
  </div>
</section>

<section class="section section-soft">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow">Müşterilerimiz</span><h2>Ne diyorlar?</h2></div></div>
    <div class="grid g3">
      <div class="quote"><div class="stars">★★★★★</div><p>“Salonumuz için özel ölçü Nain sipariş ettik. Süreç boyunca dokuma fotoğrafları gönderdiler, sonuç muhteşem.”</p><div><b>Elif K.</b> <span class="muted small">· İstanbul</span></div></div>
      <div class="quote"><div class="stars">★★★★★</div><p>“İç mimar arkadaşlar evimize gelip üç halıyı denettirdi. Hiç düşünmediğimiz bir Kum ipek halıda karar kıldık.”</p><div><b>Murat A.</b> <span class="muted small">· Ankara</span></div></div>
      <div class="quote"><div class="stars">★★★★★</div><p>“Sertifikası, faturası, sigortalı kargosu… Her şey çok profesyonel. Tebriz halımız iki günde geldi.”</p><div><b>Zeynep T.</b> <span class="muted small">· İzmir</span></div></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Halı rehberi</span>
      <h2>Orijinal İran halısı nasıl anlaşılır?</h2>
      <p>Düğüm yoğunluğu, raj ve la kavramları, ipek ile floş ayrımı, doğal boya… Doğru halıyı seçmeniz için bilmeniz gereken her şeyi rehberimizde topladık.</p>
      <a class="btn btn-outline" href="/rehber">Rehberi oku</a>
    </div>
    <figure class="split-img"><img src="/assets/img/products/isfahan-seirafian-160x240-2.jpg" alt="İsfahan halısı dokuma detayı" width="900" height="900"></figure>
  </div>
</section>
