<?php $o = fn($k, $d = '') => old($k, $d); $pricing = custom_pricing(); ?>
<section class="page-head">
  <div class="wrap">
    <span class="eyebrow">Size özel dokunur</span>
    <h1>Özel ölçü İran halısı</h1>
    <p>Mekânınızın ölçüsüne, renk paletinize ve tarzınıza göre İran'daki anlaşmalı atölyelerimizde el ile dokunan halı. Kalite ve ölçüyü seçin, tahmini fiyatı anında görün; fotoğraf gönderin, uzmanımız kesin teklifi 1 iş günü içinde iletsin.</p>
  </div>
</section>
<div class="wrap">
  <div class="steps" style="margin-bottom:50px">
    <div><b>Ölçü ve kalite</b><p class="small muted">Hesaplayıcıyla tahmini fiyatı görün, talep gönderin.</p></div>
    <div><b>Tasarım onayı</b><p class="small muted">Renk kartelası ve desen çizimi size onaya sunulur.</p></div>
    <div><b>%30 kapora ve dokuma</b><p class="small muted">Dokuma sürecinde düzenli fotoğraf ve video paylaşırız.</p></div>
    <div><b>Teslimat</b><p class="small muted">Yıkama ve kontrol sonrası sigortalı teslim.</p></div>
  </div>
  <?php if ($errors): ?><div class="flash flash-error">Lütfen işaretli alanları kontrol edin. <?= e($errors['form'] ?? '') ?></div><?php endif; ?>
  <form method="post" action="/ozel-olcu" enctype="multipart/form-data" class="calc" data-calc novalidate>
    <div class="form">
      <?= csrf_field() ?><input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
      <h3>1. Halı özellikleri</h3>
      <div class="fgrid">
        <div class="field full<?= ferr($errors, 'size') ?>"><label for="quality">Halı türü ve kalitesi *</label>
          <select id="quality" name="quality" required data-c>
            <?php foreach ($pricing as $q): ?><option value="<?= e($q['key']) ?>" <?= $o('quality', 'tebriz40') === $q['key'] ? 'selected' : '' ?>><?= e($q['name']) ?> – <?= money($q['per_m2']) ?>/m²</option><?php endforeach; ?>
          </select></div>
        <div class="field"><label for="shape">Şekil</label><select id="shape" name="shape" data-c><?php foreach (custom_shapes() as $s => $pct): ?><option value="<?= e($s) ?>" <?= $o('shape') === $s ? 'selected' : '' ?>><?= e($s) ?><?= $pct ? " (+%$pct)" : '' ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="design">Desen</label><select id="design" name="design" data-c><?php foreach (custom_design_options() as $s => $pct): ?><option value="<?= e($s) ?>" <?= $o('design') === $s ? 'selected' : '' ?>><?= e($s) ?><?= $pct ? " (+%$pct)" : '' ?></option><?php endforeach; ?></select></div>
        <div class="field<?= ferr($errors, 'size') ?>"><label for="width" data-wlabel>En (cm) *</label><input id="width" name="width" type="number" min="40" max="1000" step="1" value="<?= e($o('width', '200')) ?>" required data-c></div>
        <div class="field<?= ferr($errors, 'size') ?>" data-length-field><label for="length">Boy (cm) *</label><input id="length" name="length" type="number" min="40" max="1500" step="1" value="<?= e($o('length', '300')) ?>" required data-c></div>
        <?php if (isset($errors['size'])): ?><div class="full"><?= err($errors, 'size') ?></div><?php endif; ?>
        <div class="field full"><label for="color_pref">Renk tercihi</label><input id="color_pref" name="color_pref" placeholder="Örn: lacivert zemin, krem bordür, koltuklarla uyumlu gri tonlar" value="<?= e($o('color_pref')) ?>"></div>
        <div class="field full"><label for="notes">Notlarınız</label><textarea id="notes" name="notes" placeholder="Kullanılacak oda, mobilya renkleri, beğendiğiniz bir katalog ürünü (ör. IH-12) vb."><?= e($o('notes')) ?></textarea></div>
        <?php partial('_photos', ['errors' => $errors, 'label' => 'Oda ve referans fotoğrafları', 'max' => 8]); ?>
      </div>
      <h3 style="margin-top:24px">2. İletişim bilgileri</h3>
      <div class="fgrid">
        <div class="field<?= ferr($errors, 'name') ?>"><label for="name">Ad Soyad *</label><input id="name" name="name" value="<?= e($o('name')) ?>" required><?= err($errors, 'name') ?></div>
        <div class="field<?= ferr($errors, 'phone') ?>"><label for="phone">Telefon *</label><input id="phone" name="phone" type="tel" value="<?= e($o('phone')) ?>" required><?= err($errors, 'phone') ?></div>
        <div class="field<?= ferr($errors, 'email') ?>"><label for="email">E-posta</label><input id="email" name="email" type="email" value="<?= e($o('email')) ?>"><?= err($errors, 'email') ?></div>
        <div class="field"><label for="city">Şehir</label><input id="city" name="city" value="<?= e($o('city')) ?>"></div>
        <label class="check full<?= ferr($errors, 'kvkk') ?>"><input type="checkbox" name="kvkk" value="1" <?= $o('kvkk') ? 'checked' : '' ?>> <span><a href="/sayfa/kvkk" target="_blank">KVKK Aydınlatma Metni</a>'ni okudum; talebimin değerlendirilmesi için bilgilerimin ve fotoğraflarımın işlenmesini kabul ediyorum. *</span></label>
        <div class="full"><?= err($errors, 'kvkk') ?></div>
      </div>
      <button class="btn btn-gold btn-block" style="margin-top:18px">Teklif iste</button>
    </div>
    <aside class="estimate" aria-live="polite">
      <h3>Tahmini fiyat</h3>
      <div class="big" data-est-total>—</div>
      <table>
        <tr><td>Kalite</td><td data-est-quality>—</td></tr>
        <tr><td>Alan</td><td data-est-area>—</td></tr>
        <tr><td>Metrekare fiyatı</td><td data-est-m2>—</td></tr>
        <tr><td>Şekil / desen farkı</td><td data-est-extra>—</td></tr>
        <tr><td>Tahmini dokuma süresi</td><td data-est-days>—</td></tr>
      </table>
      <p class="small" style="margin-top:14px;color:#e8d6c0">Fiyat tahminidir; kesin fiyat desen karmaşıklığı ve renk sayısına göre teklifle belirlenir. Minimum 1 m² üzerinden hesaplanır. Yuvarlak halılar kare tezgâhta dokunduğundan çapın karesi esas alınır.</p>
    </aside>
  </form>

  <section class="section">
    <h2>Metrekare fiyat listesi</h2>
    <div style="overflow-x:auto"><table class="ptable"><thead><tr><th>Halı türü</th><th>m² fiyatı</th><th>Dokuma süresi (gün)</th><th>2×3 m örnek</th></tr></thead><tbody>
      <?php foreach ($pricing as $q): ?><tr><td><?= e($q['name']) ?></td><td><?= money($q['per_m2']) ?></td><td><?= e($q['days']) ?></td><td><?= money($q['per_m2'] * 6) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <div class="faq" style="margin-top:30px">
      <details><summary>Özel ölçü halı ne kadar sürede teslim edilir?</summary><p>Kaliteye ve ölçüye göre 1 ile 9 ay arasında değişir. Kilim ve Gabbeh en hızlı, saf ipek Kum halıları en uzun süren türlerdir.</p></details>
      <details><summary>Ödeme nasıl yapılır?</summary><p>Tasarım onayından sonra %30 kapora alınır, kalan tutar teslimattan önce ödenir. Kapora kartla veya havale ile ödenebilir.</p></details>
      <details><summary>Özel ölçü halılar iade edilebilir mi?</summary><p>Kişiye özel üretilen ürünler Mesafeli Sözleşmeler Yönetmeliği gereği cayma hakkı kapsamı dışındadır. Bu nedenle her aşamada onayınızı alıyoruz.</p></details>
    </div>
  </section>
</div>
