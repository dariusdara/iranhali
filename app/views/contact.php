<?php $o = fn($k, $d = '') => old($k, $d); $topic = $_GET['konu'] ?? $o('type', 'iletisim'); ?>
<section class="page-head"><div class="wrap"><h1>İletişim</h1><p>Sorularınız, evde deneme talepleriniz veya halınızın fotoğrafıyla değerleme/yıkama talepleriniz için bize yazın.</p></div></section>
<div class="wrap split" style="align-items:start;margin-bottom:60px">
  <form method="post" action="/iletisim" enctype="multipart/form-data" class="form" novalidate>
    <?= csrf_field() ?><input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
    <?php if ($errors): ?><div class="flash flash-error">Lütfen işaretli alanları kontrol edin. <?= e($errors['form'] ?? '') ?></div><?php endif; ?>
    <div class="fgrid">
      <div class="field full"><label for="type">Konu</label><select id="type" name="type">
        <?php foreach (['iletisim' => 'Genel soru', 'urun' => 'Ürün bilgisi / fotoğrafla halı arama', 'evde-deneme' => 'Evde ücretsiz deneme', 'yikama' => 'Halı yıkama, tamir veya değerleme'] as $k => $v): ?><option value="<?= $k ?>" <?= $topic === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?>
      </select></div>
      <div class="field<?= ferr($errors, 'name') ?>"><label for="name">Ad Soyad *</label><input id="name" name="name" value="<?= e($o('name')) ?>" required><?= err($errors, 'name') ?></div>
      <div class="field<?= ferr($errors, 'phone') ?>"><label for="phone">Telefon</label><input id="phone" name="phone" type="tel" value="<?= e($o('phone')) ?>"><?= err($errors, 'phone') ?></div>
      <div class="field full"><label for="email">E-posta</label><input id="email" name="email" type="email" value="<?= e($o('email')) ?>"></div>
      <div class="field full"><label for="subject">Başlık</label><input id="subject" name="subject" value="<?= e($o('subject')) ?>"></div>
      <div class="field full<?= ferr($errors, 'body') ?>"><label for="body">Mesajınız *</label><textarea id="body" name="body"><?= e($o('body')) ?></textarea><?= err($errors, 'body') ?></div>
      <?php partial('_photos', ['errors' => $errors, 'label' => 'Fotoğraf ekleyin (isteğe bağlı)', 'max' => 5, 'hint' => 'Halınızın, beğendiğiniz bir desenin veya odanızın fotoğrafı']); ?>
      <label class="check full<?= ferr($errors, 'kvkk') ?>"><input type="checkbox" name="kvkk" value="1"> <span><a href="/sayfa/kvkk" target="_blank">KVKK Aydınlatma Metni</a>'ni okudum. *</span></label>
      <div class="full"><?= err($errors, 'kvkk') ?></div>
    </div>
    <button class="btn" style="margin-top:14px">Gönder</button>
  </form>
  <div>
    <div class="box">
      <h3>Mağazamız</h3>
      <p><?= e(setting('address')) ?><br><?= e(setting('working_hours')) ?></p>
      <p>Telefon: <a href="tel:<?= e(preg_replace('/\s/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a><br>E-posta: <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
      <a class="btn btn-wa" href="<?= e(wa_link('Merhaba, bilgi almak istiyorum.')) ?>" target="_blank" rel="noopener">WhatsApp'tan yazın</a>
    </div>
    <div class="box" style="padding:0;overflow:hidden">
      <iframe title="Harita" src="https://www.google.com/maps?q=<?= rawurlencode(setting('address')) ?>&output=embed" style="border:0;width:100%;height:300px" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</div>
