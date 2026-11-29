<?php $c = $c ?? []; $v = fn($k) => e((string) ($c[$k] ?? old($k))); ?>
<div class="fgrid">
  <div class="field full"><label>Ad soyad *</label><input name="name" required value="<?= $v('name') ?>"></div>
  <div class="field"><label>Telefon</label><input name="phone" type="tel" value="<?= $v('phone') ?>" placeholder="05xx xxx xx xx"></div>
  <div class="field"><label>E-posta</label><input name="email" type="email" value="<?= $v('email') ?>"></div>
  <div class="field"><label>Şehir</label><input name="city" value="<?= $v('city') ?>" list="tr-cities"></div>
  <div class="field"><label>Etiketler</label><input name="tags" value="<?= $v('tags') ?>" placeholder="VIP, mimar, toptan"></div>
  <div class="field full"><label>Adres</label><input name="address" value="<?= $v('address') ?>"></div>
  <div class="field"><label>Firma</label><input name="company" value="<?= $v('company') ?>"></div>
  <div class="field"><label>Vergi no / TC</label><input name="tax_no" value="<?= $v('tax_no') ?>"></div>
  <div class="field full"><label>Genel not</label><textarea name="notes" placeholder="Tercihleri, ev ölçüleri, beğendiği desenler…"><?= $v('notes') ?></textarea></div>
</div>
<datalist id="tr-cities"><?php foreach (tr_cities() as $ct): ?><option value="<?= e($ct) ?>"><?php endforeach; ?></datalist>
