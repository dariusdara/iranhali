<?php $link = abs_url('/teklif/' . $r['token']); ?>
<div class="adm-grid2">
  <div>
    <div class="panel">
      <h2>Talep detayı</h2>
      <table class="tbl">
        <tr><td>Kalite</td><td><?= e($r['quality_name']) ?></td></tr>
        <tr><td>Ölçü</td><td><?= e(custom_size_text($r)) ?></td></tr>
        <tr><td>Desen</td><td><?= e($r['design_pref']) ?></td></tr>
        <tr><td>Renk tercihi</td><td><?= e($r['color_pref']) ?: '—' ?></td></tr>
        <tr><td>Sistem tahmini</td><td><?= money($r['estimate']) ?></td></tr>
        <tr><td>Not</td><td><?= nl2br(e($r['notes'])) ?: '—' ?></td></tr>
        <tr><td>Tarih</td><td><?= e(tr_date($r['created_at'])) ?></td></tr>
      </table>
    </div>
    <div class="panel"><h2>Müşteri</h2>
      <p><b><?= e($r['name']) ?></b> · <?= e($r['city']) ?><br><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a><?= $r['email'] ? ' · <a href="mailto:' . e($r['email']) . '">' . e($r['email']) . '</a>' : '' ?></p>
      <a class="btn btn-sm btn-wa" target="_blank" rel="noopener" href="https://wa.me/<?= e(preg_replace('/^0/', '90', preg_replace('/\D/', '', $r['phone']))) ?>?text=<?= rawurlencode("Merhaba {$r['name']}, {$r['ref']} numaralı özel ölçü talebiniz için teklifimiz hazır: $link") ?>">WhatsApp ile teklif linkini gönder</a>
    </div>
    <div class="panel"><h2>Gönderilen fotoğraflar</h2><?php partial('admin/_files', ['r' => $r]); ?></div>
  </div>
  <form method="post" class="panel">
    <?= csrf_field() ?>
    <div class="field"><label>Durum</label><select name="status"><?php foreach (['yeni', 'inceleniyor', 'teklif_verildi', 'onaylandi', 'uretimde', 'tamamlandi', 'iptal'] as $s): ?><option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option><?php endforeach; ?></select></div>
    <div class="field" style="margin-top:10px"><label>Teklif fiyatı (₺)</label><input name="offer_price" value="<?= e($r['offer_price'] ? (string) (float) $r['offer_price'] : '') ?>" inputmode="decimal" placeholder="<?= e((string) (float) $r['estimate']) ?>"></div>
    <div class="field" style="margin-top:10px"><label>Teslim süresi (gün)</label><input name="offer_days" type="number" value="<?= e($r['offer_days']) ?>"></div>
    <div class="field" style="margin-top:10px"><label>Müşteriye teklif notu</label><textarea name="offer_note" placeholder="Desen, renk, kapora koşulları…"><?= e($r['offer_note']) ?></textarea></div>
    <div class="field" style="margin-top:10px"><label>İç not</label><textarea name="admin_note"><?= e($r['admin_note']) ?></textarea></div>
    <p class="small muted">Durumu "Teklif Verildi" yapıp fiyat girdiğinizde müşteri aşağıdaki bağlantıdan teklifi görüp onaylayarak ödeme yapabilir (e-postası varsa otomatik bildirilir).</p>
    <input readonly value="<?= e($link) ?>" onclick="this.select()" style="width:100%;padding:8px;font-size:12px">
    <button class="btn btn-block" style="margin-top:12px">Kaydet</button>
    <?php if ($r['order_id']): ?><a class="btn btn-light btn-block" style="margin-top:8px" href="/yonetim/siparis/<?= (int) $r['order_id'] ?>">Oluşan siparişi aç</a><?php endif; ?>
  </form>
</div>
