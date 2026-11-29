<?php $o = fn($k, $d = '') => old($k, $d); ?>
<section class="page-head">
  <div class="wrap">
    <span class="eyebrow">İç mimarlık</span>
    <h1>Mekânınıza en doğru halı</h1>
    <p>Bir halı odanın tüm havasını belirler. İç mimarlarımız ölçü, renk, ışık ve mobilya düzeninizi analiz ederek koleksiyonumuzdan ya da özel üretimle size en uygun halıyı önerir.</p>
  </div>
</section>
<div class="wrap">
  <div class="grid g3" style="margin-bottom:50px">
    <?php foreach (design_packages() as $k => [$t, $price, $desc]): ?>
    <div class="svc"><h3><?= e($t) ?></h3><b class="svc-price"><?= e($price) ?></b><p><?= e($desc) ?></p><a class="btn btn-outline" href="?paket=<?= $k ?>#randevu">Bu paketi seç</a></div>
    <?php endforeach; ?>
  </div>
  <div class="split" style="margin-bottom:50px">
    <div>
      <h2>Nasıl çalışıyoruz?</h2>
      <ul class="checks">
        <li>Odanızın 3–4 farklı açıdan fotoğrafını ve yaklaşık ölçüsünü gönderin</li>
        <li>İç mimarımız renk ve oran analizi yapar, mobilya yerleşimine göre ideal halı ölçüsünü belirler</li>
        <li>Koleksiyondan 3–5 öneriyi, halının odanızda nasıl duracağını gösteren görsellerle sunarız</li>
        <li>Beğendiğiniz halıları evinizde ücretsiz deneyebilirsiniz (İstanbul içi)</li>
        <li>Uygun ölçüde bulunmazsa özel ölçü dokuma teklifi hazırlarız</li>
      </ul>
    </div>
    <figure class="split-img"><img src="/assets/img/products/nain-9la-200x300-4.jpg" alt="Oturma odasında Nain halısı" width="1100" height="785"></figure>
  </div>
  <?php if ($errors): ?><div class="flash flash-error">Lütfen işaretli alanları kontrol edin. <?= e($errors['form'] ?? '') ?></div><?php endif; ?>
  <form method="post" action="/ic-mimarlik" enctype="multipart/form-data" class="form" style="margin-bottom:60px" novalidate id="randevu">
    <?= csrf_field() ?><input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
    <h2>Randevu / danışmanlık talebi</h2>
    <div class="radio-cards<?= ferr($errors, 'package') ?>" style="margin-bottom:20px">
      <?php foreach (design_packages() as $k => [$t, $price]): ?>
      <label><input type="radio" name="package" value="<?= $k ?>" <?= $o('package', $_GET['paket'] ?? 'online') === $k ? 'checked' : '' ?> data-pkg> <b><?= e($t) ?></b><em><?= e($price) ?></em></label>
      <?php endforeach; ?>
    </div>
    <?= err($errors, 'package') ?>
    <div class="fgrid">
      <div class="field"><label for="room_type">Mekân</label><select id="room_type" name="room_type"><?php foreach (['Salon / Oturma odası', 'Yemek odası', 'Yatak odası', 'Çalışma odası', 'Antre / Koridor', 'Çocuk odası', 'Ofis / Ticari alan', 'Tüm ev'] as $v): ?><option <?= $o('room_type') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="style">Tarzınız</label><select id="style" name="style"><?php foreach (['Klasik', 'Modern', 'Minimal', 'Bohem', 'Eklektik', 'Rustik', 'Henüz karar vermedim'] as $v): ?><option <?= $o('style') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="room_width">Oda eni (m)</label><input id="room_width" name="room_width" inputmode="decimal" placeholder="4,2" value="<?= e($o('room_width')) ?>"></div>
      <div class="field"><label for="room_length">Oda boyu (m)</label><input id="room_length" name="room_length" inputmode="decimal" placeholder="5,5" value="<?= e($o('room_length')) ?>"></div>
      <div class="field"><label for="budget">Halı bütçesi</label><select id="budget" name="budget"><?php foreach (['50.000 ₺ altı', '50.000 – 150.000 ₺', '150.000 – 300.000 ₺', '300.000 ₺ üzeri', 'Belirtmek istemiyorum'] as $v): ?><option <?= $o('budget') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="meeting_type">Görüşme şekli</label><select id="meeting_type" name="meeting_type"><?php foreach (['Görüntülü görüşme', 'Telefon', 'Mağazada', 'Evimde / iş yerimde'] as $v): ?><option <?= $o('meeting_type') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
      <div class="field<?= ferr($errors, 'preferred_date') ?>"><label for="preferred_date">Tercih ettiğiniz tarih</label><input id="preferred_date" name="preferred_date" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= e($o('preferred_date')) ?>"><?= err($errors, 'preferred_date') ?></div>
      <div class="field"><label for="preferred_time">Saat aralığı</label><select id="preferred_time" name="preferred_time"><?php foreach (['10:00 – 12:00', '12:00 – 14:00', '14:00 – 16:00', '16:00 – 18:00', '18:00 – 20:00'] as $v): ?><option <?= $o('preferred_time') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
      <div class="field full<?= ferr($errors, 'address') ?>" data-address><label for="address">Adres (yerinde keşif için)</label><textarea id="address" name="address" style="min-height:70px"><?= e($o('address')) ?></textarea><?= err($errors, 'address') ?></div>
      <?php partial('_photos', ['errors' => $errors, 'label' => 'Odanızın fotoğrafları', 'max' => 10, 'hint' => 'Odayı farklı köşelerden, gün ışığında çekin; mobilyalar görünsün']); ?>
      <div class="field full"><label for="notes">Eklemek istedikleriniz</label><textarea id="notes" name="notes" placeholder="Mevcut mobilya renkleri, sevdiğiniz/sevmediğiniz renkler, evcil hayvan, çocuk vb."><?= e($o('notes')) ?></textarea></div>
      <div class="field<?= ferr($errors, 'name') ?>"><label for="name">Ad Soyad *</label><input id="name" name="name" value="<?= e($o('name')) ?>" required><?= err($errors, 'name') ?></div>
      <div class="field<?= ferr($errors, 'phone') ?>"><label for="phone">Telefon *</label><input id="phone" name="phone" type="tel" value="<?= e($o('phone')) ?>" required><?= err($errors, 'phone') ?></div>
      <div class="field<?= ferr($errors, 'email') ?>"><label for="email">E-posta</label><input id="email" name="email" type="email" value="<?= e($o('email')) ?>"><?= err($errors, 'email') ?></div>
      <div class="field"><label for="city">Şehir</label><input id="city" name="city" value="<?= e($o('city')) ?>"></div>
      <label class="check full<?= ferr($errors, 'kvkk') ?>"><input type="checkbox" name="kvkk" value="1" <?= $o('kvkk') ? 'checked' : '' ?>> <span><a href="/sayfa/kvkk" target="_blank">KVKK Aydınlatma Metni</a>'ni okudum; danışmanlık hizmeti için bilgilerimin ve fotoğraflarımın işlenmesini kabul ediyorum. *</span></label>
      <div class="full"><?= err($errors, 'kvkk') ?></div>
    </div>
    <button class="btn btn-gold" style="margin-top:16px">Randevu talebi gönder</button>
  </form>
</div>
