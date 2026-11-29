<div class="adm-grid2">
  <div>
    <div class="panel"><h2>Talep detayı</h2>
      <table class="tbl">
        <tr><td>Paket</td><td><?= e(design_packages()[$r['package']][0] ?? $r['package']) ?></td></tr>
        <tr><td>Mekân</td><td><?= e($r['room_type']) ?><?= $r['room_width'] ? ' · ' . e(str_replace('.', ',', (string) $r['room_width'])) . ' × ' . e(str_replace('.', ',', (string) $r['room_length'])) . ' m' : '' ?></td></tr>
        <tr><td>Tarz</td><td><?= e($r['style']) ?></td></tr>
        <tr><td>Bütçe</td><td><?= e($r['budget']) ?></td></tr>
        <tr><td>Görüşme</td><td><?= e($r['meeting_type']) ?></td></tr>
        <tr><td>Tercih edilen</td><td><?= e($r['preferred_date']) ?> <?= e($r['preferred_time']) ?></td></tr>
        <?php if ($r['address']): ?><tr><td>Adres</td><td><?= nl2br(e($r['address'])) ?></td></tr><?php endif; ?>
        <tr><td>Not</td><td><?= nl2br(e($r['notes'])) ?: '—' ?></td></tr>
      </table>
    </div>
    <div class="panel"><h2>Müşteri</h2><p><b><?= e($r['name']) ?></b> · <?= e($r['city']) ?><br><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a><?= $r['email'] ? ' · ' . e($r['email']) : '' ?></p>
      <a class="btn btn-sm btn-wa" target="_blank" rel="noopener" href="https://wa.me/<?= e(preg_replace('/^0/', '90', preg_replace('/\D/', '', $r['phone']))) ?>">WhatsApp</a></div>
    <div class="panel"><h2>Oda fotoğrafları</h2><?php partial('admin/_files', ['r' => $r]); ?></div>
  </div>
  <form method="post" class="panel">
    <?= csrf_field() ?>
    <div class="field"><label>Durum</label><select name="status"><?php foreach (['yeni', 'inceleniyor', 'randevu', 'tamamlandi', 'iptal'] as $s): ?><option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option><?php endforeach; ?></select></div>
    <div class="field" style="margin-top:10px"><label>Randevu tarihi ve saati</label><input type="datetime-local" name="appointment_at" value="<?= e($r['appointment_at'] ? str_replace(' ', 'T', substr($r['appointment_at'], 0, 16)) : '') ?>"></div>
    <div class="field" style="margin-top:10px"><label>İç not / öneriler</label><textarea name="admin_note" rows="6"><?= e($r['admin_note']) ?></textarea></div>
    <label class="check"><input type="checkbox" name="notify_customer" value="1" checked> Randevu verilince müşteriye e-posta gönder</label>
    <button class="btn btn-block">Kaydet</button>
  </form>
</div>
