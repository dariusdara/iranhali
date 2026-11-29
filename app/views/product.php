<?php $imgs = product_images($p) ?: ['/assets/img/placeholder.svg']; $off = discount_pct($p); $isFav = in_array((int) $p['id'], favorites(), true);
$waText = "Merhaba, {$p['title']} (" . product_size($p) . ", Ürün kodu IH-{$p['id']}) hakkında bilgi almak istiyorum. " . abs_url(product_url($p));
$labels = ['Ana görünüm', 'Dokuma detayı', 'Köşe ve saçak', 'Mekânda görünüm'];
?>
<div class="wrap">
  <div class="crumbs"><a href="/">Ana sayfa</a><span>›</span><a href="/halilar">İran Halıları</a><span>›</span><a href="/koleksiyon/<?= e(slugify($p['origin'])) ?>"><?= e($p['origin']) ?></a><span>›</span><?= e($p['title']) ?></div>
  <?php if ($p['status'] !== 'active'): ?><div class="flash flash-info">Bu ürün yayında değil (yalnızca yönetici görüyor).</div><?php endif; ?>
  <div class="pd">
    <div class="gallery" data-gallery>
      <div class="gallery-main" data-zoom><img src="<?= e($imgs[0]) ?>" alt="<?= e($p['title']) ?>" data-main width="900" height="900"></div>
      <?php if (count($imgs) > 1): ?>
      <div class="thumbs"><?php foreach ($imgs as $i => $im): ?><button type="button" class="<?= $i ? '' : 'on' ?>" data-src="<?= e($im) ?>" aria-label="<?= e($labels[$i] ?? 'Görsel ' . ($i + 1)) ?>"><img src="<?= e($im) ?>" alt="" loading="lazy"></button><?php endforeach; ?></div>
      <?php endif; ?>
      <p class="small muted" style="margin-top:8px">Görsele tıklayarak yakınlaştırabilirsiniz. Gerçek ürün fotoğrafları için WhatsApp'tan video isteyebilirsiniz.</p>
    </div>
    <div class="pd-info">
      <span class="card-origin"><?= e($p['origin']) ?> · Ürün kodu IH-<?= (int) $p['id'] ?></span>
      <h1><?= e($p['title']) ?></h1>
      <div class="muted"><?= e(product_size($p)) ?> · <?= e(number_format(product_area($p), 2, ',', '.')) ?> m² · <?= e($p['material']) ?></div>
      <div class="pd-price"><b><?= money($p['price']) ?></b><?php if ($off): ?><s><?= money($p['old_price']) ?></s><span class="off">%<?= $off ?></span><?php endif; ?></div>
      <div class="inst">12 aya varan taksit · Aylık <?= money(ceil($p['price'] / 12)) ?>'den başlayan · <?= $p['price'] >= (float) setting('free_shipping_over') ? 'Ücretsiz sigortalı kargo' : 'Kargo: ' . money(setting('shipping_fee')) ?></div>

      <?php if ($p['stock'] > 0): ?>
      <form method="post" action="/sepet/ekle" class="pd-actions" data-add-cart>
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
        <button class="btn" name="add" value="1">Sepete ekle</button>
        <button class="btn btn-gold" name="buy_now" value="1">Hemen satın al</button>
      </form>
      <p class="small" style="color:var(--ok);margin-top:-6px">● Stokta, tek parça. 1–3 iş gününde kargoda.</p>
      <?php else: ?>
      <div class="flash flash-info" style="margin:16px 0">Bu halı satılmıştır. Benzerini özel olarak dokutmak için <a href="/ozel-olcu">özel ölçü sipariş</a> verebilirsiniz.</div>
      <?php endif; ?>
      <div class="pd-actions">
        <a class="btn btn-wa" href="<?= e(wa_link($waText)) ?>" target="_blank" rel="noopener">WhatsApp'tan sor</a>
        <button type="button" class="btn btn-outline <?= $isFav ? 'on' : '' ?>" data-fav="<?= (int) $p['id'] ?>" data-fav-text><?= $isFav ? '♥ Favorilerde' : '♡ Favorilere ekle' ?></button>
      </div>
      <div class="pd-perks">
        <div>✓ Orijinallik sertifikası</div><div>✓ 14 gün koşulsuz iade</div>
        <div>✓ Evde ücretsiz deneme</div><div>✓ Sigortalı özel ambalaj</div>
      </div>

      <table class="specs">
        <tr><th>Menşe</th><td><?= e($p['origin']) ?>, İran</td></tr>
        <tr><th>Ölçü</th><td><?= e(product_size($p)) ?> (<?= e(number_format(product_area($p), 2, ',', '.')) ?> m²)</td></tr>
        <tr><th>Malzeme</th><td><?= e($p['material']) ?></td></tr>
        <?php if ($p['knot_density']): ?><tr><th>Düğüm yoğunluğu</th><td>≈ <?= number_format((int) $p['knot_density'], 0, ',', '.') ?> düğüm/m²</td></tr><?php endif; ?>
        <?php if ($p['raj'] && $p['raj'] !== '—'): ?><tr><th>Kalite (Raj / La)</th><td><?= e($p['raj']) ?></td></tr><?php endif; ?>
        <tr><th>Dokuma</th><td><?= str_contains($p['material'], 'Düz') ? 'El dokuması, düz (kilim) tekniği' : 'El dokuması, düğümlü' ?></td></tr>
        <tr><th>Hav yüksekliği</th><td><?= e($p['pile']) ?></td></tr>
        <tr><th>Yaş</th><td><?= e($p['age']) ?><?= $p['year'] ? ' (' . (int) $p['year'] . ' civarı)' : '' ?></td></tr>
        <tr><th>Renk</th><td><?= e($p['color']) ?></td></tr>
        <tr><th>Ağırlık</th><td>≈ <?= e(str_replace('.', ',', (string) $p['weight'])) ?> kg</td></tr>
      </table>

      <div class="size-viz" aria-label="Ölçü karşılaştırma">
        <b class="small">Ölçü karşılaştırma</b>
        <?php $W = (int) $p['width_cm']; $L = (int) $p['length_cm']; $sc = 200 / max($W, $L, 300); ?>
        <svg viewBox="0 0 320 230" role="img" aria-label="Halının bir kanepe ve insan boyuna göre ölçüsü">
          <?php if ($p['shape'] === 'Yuvarlak'): ?><circle cx="<?= 20 + $W * $sc / 2 ?>" cy="<?= 220 - $W * $sc / 2 ?>" r="<?= $W * $sc / 2 ?>" fill="#c9a45c55" stroke="#5b1a1f"/>
          <?php else: ?><rect x="20" y="<?= 220 - $L * $sc ?>" width="<?= $W * $sc ?>" height="<?= $L * $sc ?>" fill="#c9a45c55" stroke="#5b1a1f"/><?php endif; ?>
          <rect x="<?= 40 + $W * $sc ?>" y="<?= 220 - 90 * $sc ?>" width="<?= 220 * $sc ?>" height="<?= 90 * $sc ?>" rx="6" fill="#8b8178"/>
          <text x="<?= 40 + $W * $sc ?>" y="<?= 214 - 90 * $sc ?>" font-size="10" fill="#6f625a">Kanepe 220 cm</text>
          <text x="20" y="<?= 214 - ($p['shape'] === 'Yuvarlak' ? $W : $L) * $sc ?>" font-size="10" fill="#5b1a1f"><?= e(product_size($p)) ?></text>
        </svg>
      </div>

      <div class="tabs">
        <details open><summary>Ürün açıklaması</summary><div><?= nl2br(e($p['description'])) ?></div></details>
        <details><summary>Bakım önerileri</summary><div>Haftada bir hav yönünde, döner başlıksız süpürge ile süpürün. Sıvı dökülmelerinde ovalamadan, emici bir bezle bastırarak kurulayın. Halınızı yılda iki kez 180° çevirerek eşit solma sağlayın. 2–3 yılda bir profesyonel el yıkaması önerilir; müşterilerimize indirimli yıkama ve tamir hizmeti sunuyoruz.</div></details>
        <details><summary>Kargo ve iade</summary><div>Halılar rulo halinde, nem ve darbeye karşı özel ambalajla, sigortalı olarak gönderilir. İstanbul içi teslimat 1–2, diğer iller 2–4 iş günüdür. Teslimden itibaren 14 gün içinde koşulsuz iade hakkınız vardır. <a href="/sayfa/iade-degisim">Ayrıntılar</a></div></details>
        <details id="soru"><summary>Soru sor / Evde deneme talebi</summary><div>
          <form method="post" action="/iletisim" enctype="multipart/form-data" class="fgrid" style="margin-top:8px">
            <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="back" value="<?= e(product_url($p)) ?>"><input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
            <input type="hidden" name="subject" value="<?= e($p['title'] . ' – IH-' . $p['id']) ?>">
            <div class="field full"><label>Talep türü</label><select name="type"><option value="urun">Ürün hakkında soru</option><option value="evde-deneme">Evde ücretsiz deneme</option></select></div>
            <div class="field"><label>Ad Soyad *</label><input name="name" required value="<?= e(old('name')) ?>"></div>
            <div class="field"><label>Telefon *</label><input name="phone" type="tel" required value="<?= e(old('phone')) ?>"></div>
            <div class="field full"><label>E-posta</label><input name="email" type="email" value="<?= e(old('email')) ?>"></div>
            <div class="field full"><label>Mesajınız</label><textarea name="body" placeholder="Örn: Salonum 4×5 m, bu halı uygun olur mu?"><?= e(old('body')) ?></textarea></div>
            <div class="field full"><label>Odanızın fotoğrafı (isteğe bağlı)</label><input type="file" name="photos[]" accept="image/*" multiple></div>
            <label class="check full"><input type="checkbox" name="kvkk" value="1" required> <span><a href="/sayfa/kvkk" target="_blank">KVKK Aydınlatma Metni</a>'ni okudum, iletişim amacıyla verilerimin işlenmesini kabul ediyorum.</span></label>
            <div class="full"><button class="btn">Gönder</button></div>
          </form>
        </div></details>
      </div>
    </div>
  </div>

  <?php if ($similar): ?>
  <section class="section" style="padding-top:20px">
    <div class="section-head"><h2>Benzer halılar</h2></div>
    <div class="grid products g4"><?php foreach ($similar as $s) partial('_card', ['p' => $s]); ?></div>
  </section>
  <?php endif; ?>
</div>
