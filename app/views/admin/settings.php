<?php $s = fn($k) => e(setting($k)); ?>
<div class="adm-grid2">
  <form method="post" class="panel">
    <?= csrf_field() ?><input type="hidden" name="section" value="general">
    <h2>Genel ayarlar</h2>
    <div class="fgrid">
      <div class="field"><label>Site adı</label><input name="site_name" value="<?= $s('site_name') ?>"></div>
      <div class="field"><label>Slogan</label><input name="tagline" value="<?= $s('tagline') ?>"></div>
      <div class="field"><label>Telefon</label><input name="phone" value="<?= $s('phone') ?>"></div>
      <div class="field"><label>WhatsApp numarası (90 ile)</label><input name="whatsapp" value="<?= $s('whatsapp') ?>" placeholder="905xxxxxxxxx"></div>
      <div class="field"><label>E-posta (sitede görünen)</label><input name="email" value="<?= $s('email') ?>"></div>
      <div class="field"><label>Bildirim e-postası (yeni sipariş/talep)</label><input name="notify_email" value="<?= $s('notify_email') ?>"></div>
      <div class="field full"><label>Adres</label><input name="address" value="<?= $s('address') ?>"></div>
      <div class="field"><label>Çalışma saatleri</label><input name="working_hours" value="<?= $s('working_hours') ?>"></div>
      <div class="field"><label>Instagram</label><input name="instagram" value="<?= $s('instagram') ?>"></div>
      <div class="field"><label>Şirket unvanı</label><input name="company_title" value="<?= $s('company_title') ?>"></div>
      <div class="field"><label>MERSİS no</label><input name="mersis" value="<?= $s('mersis') ?>"></div>
      <div class="field"><label>Banka</label><input name="bank_name" value="<?= $s('bank_name') ?>"></div>
      <div class="field"><label>Hesap sahibi</label><input name="bank_holder" value="<?= $s('bank_holder') ?>"></div>
      <div class="field full"><label>IBAN</label><input name="iban" value="<?= $s('iban') ?>"></div>
      <div class="field"><label>Kargo ücreti (₺)</label><input name="shipping_fee" type="number" value="<?= $s('shipping_fee') ?>"></div>
      <div class="field"><label>Ücretsiz kargo alt limiti (₺)</label><input name="free_shipping_over" type="number" value="<?= $s('free_shipping_over') ?>"></div>
      <div class="field"><label>Komisyon oranı (%)</label><input name="commission_rate" type="number" step="0.5" value="<?= $s('commission_rate') ?>"></div>
      <div class="field"><label>Yerinde keşif ücreti (₺)</label><input name="design_onsite_fee" type="number" value="<?= $s('design_onsite_fee') ?>"></div>
      <label class="check full"><input type="checkbox" name="payment_test_mode" value="1" <?= setting('payment_test_mode') === '1' ? 'checked' : '' ?>> Ödeme test modu (kartla ödeme simülasyonu; gerçek POS bağlanana kadar açık kalmalı)</label>
    </div>
    <button class="btn" style="margin-top:12px">Kaydet</button>
  </form>
  <div>
    <form method="post" class="panel">
      <?= csrf_field() ?><input type="hidden" name="section" value="pricing">
      <h2>Özel ölçü m² fiyatları</h2>
      <table class="tbl" data-pricing><tr><th>Halı türü</th><th>₺/m²</th><th>Süre (gün)</th></tr>
      <?php foreach (custom_pricing() as $i => $q): ?><tr><td><input type="hidden" name="pq[<?= $i ?>][key]" value="<?= e($q['key']) ?>"><input name="pq[<?= $i ?>][name]" value="<?= e($q['name']) ?>"></td><td><input name="pq[<?= $i ?>][per_m2]" type="number" value="<?= e((string) $q['per_m2']) ?>" style="width:100px"></td><td><input name="pq[<?= $i ?>][days]" value="<?= e($q['days']) ?>" style="width:90px"></td></tr><?php endforeach; ?>
      <?php $i = count(custom_pricing()); ?><tr><td><input type="hidden" name="pq[<?= $i ?>][key]" value=""><input name="pq[<?= $i ?>][name]" placeholder="Yeni tür ekle"></td><td><input name="pq[<?= $i ?>][per_m2]" type="number" style="width:100px"></td><td><input name="pq[<?= $i ?>][days]" style="width:90px"></td></tr>
      </table>
      <p class="small muted">Bir satırı silmek için adını boşaltın.</p>
      <button class="btn">Fiyatları kaydet</button>
    </form>
    <form method="post" class="panel">
      <?= csrf_field() ?><input type="hidden" name="section" value="password">
      <h2>Giriş bilgileri</h2>
      <div class="field"><label>Giriş e-postası</label><input name="email" type="email" value="<?= e(val('SELECT email FROM admins WHERE id = ?', [$_SESSION['admin_id']])) ?>"></div>
      <div class="field" style="margin-top:8px"><label>Mevcut şifre</label><input name="current" type="password" autocomplete="current-password" required></div>
      <div class="field" style="margin-top:8px"><label>Yeni şifre (min. 10 karakter)</label><input name="new" type="password" autocomplete="new-password" required></div>
      <div class="field" style="margin-top:8px"><label>Yeni şifre (tekrar)</label><input name="new2" type="password" autocomplete="new-password" required></div>
      <button class="btn" style="margin-top:12px">Güncelle</button>
    </form>
  </div>
</div>
