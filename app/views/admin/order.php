<div class="adm-grid2">
  <div>
    <div class="panel">
      <h2>Ürünler</h2>
      <table class="tbl"><?php foreach ($items as $it): ?><tr><td><?php if ($it['product_id']): ?><a href="/yonetim/urun/<?= (int) $it['product_id'] ?>"><?= e($it['title']) ?></a><?php else: ?><?= e($it['title']) ?><?php endif; ?><br><span class="small muted"><?= e($it['details']) ?></span></td><td><?= (int) $it['qty'] ?> × <?= money($it['price']) ?></td></tr><?php endforeach; ?>
      <tr><td>Ara toplam</td><td><?= money($o['subtotal']) ?></td></tr>
      <?php if ($o['discount'] > 0): ?><tr><td>İndirim (<?= e($o['coupon']) ?>)</td><td>−<?= money($o['discount']) ?></td></tr><?php endif; ?>
      <tr><td>Kargo</td><td><?= money($o['shipping']) ?></td></tr>
      <tr><td><b>Toplam</b></td><td><b><?= money($o['total']) ?></b></td></tr>
      <tr><td>Komisyon (%<?= e(setting('commission_rate')) ?>)</td><td><?= money($o['total'] * (float) setting('commission_rate') / 100) ?></td></tr></table>
      <?php if ($o['custom_request_id']): ?><p><a href="/yonetim/ozel-olcu/<?= (int) $o['custom_request_id'] ?>">İlgili özel ölçü talebini aç →</a></p><?php endif; ?>
    </div>
    <div class="panel">
      <h2>Müşteri</h2>
      <p><b><?= e($o['customer_name']) ?></b><br><a href="tel:<?= e($o['phone']) ?>"><?= e($o['phone']) ?></a> · <a href="mailto:<?= e($o['email']) ?>"><?= e($o['email']) ?></a><br>
      <a class="btn btn-sm btn-wa" style="margin-top:6px" target="_blank" rel="noopener" href="https://wa.me/<?= e(preg_replace('/^0/', '90', preg_replace('/\D/', '', $o['phone']))) ?>?text=<?= rawurlencode('Merhaba ' . $o['customer_name'] . ', ' . $o['order_no'] . ' numaralı siparişiniz hakkında yazıyoruz.') ?>">WhatsApp</a></p>
      <h3>Teslimat adresi</h3><p><?= nl2br(e($o['address'])) ?><br><?= e($o['district']) ?> / <?= e($o['city']) ?> <?= e($o['postal_code']) ?></p>
      <h3>Fatura</h3><p><?= $o['invoice_type'] === 'kurumsal' ? e($o['company']) . '<br>VD: ' . e($o['tax_office']) . ' · VN: ' . e($o['tax_no']) : 'Bireysel' . ($o['tc_no'] ? ' · TC: ' . e($o['tc_no']) : '') ?></p>
      <?php if ($o['note']): ?><h3>Müşteri notu</h3><p><?= nl2br(e($o['note'])) ?></p><?php endif; ?>
    </div>
  </div>
  <form method="post" class="panel">
    <?= csrf_field() ?>
    <p>Tarih: <?= e(tr_date($o['created_at'])) ?><br>Ödeme: <?= e(payment_label($o['payment_method'])) ?><?= $o['card_last4'] ? ' (**** ' . e($o['card_last4']) . ')' : '' ?></p>
    <div class="field"><label>Sipariş durumu</label><select name="status"><?php foreach (order_statuses() as $s): ?><option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option><?php endforeach; ?></select></div>
    <div class="field" style="margin-top:10px"><label>Ödeme durumu</label><select name="payment_status"><?php foreach (['beklemede', 'odendi', 'basarisiz', 'iade'] as $s): ?><option value="<?= $s ?>" <?= $o['payment_status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option><?php endforeach; ?></select><span class="small muted">Havale geldiğinde "Ödendi" yapın.</span></div>
    <div class="field" style="margin-top:10px"><label>Kargo firması</label><input name="cargo_company" value="<?= e($o['cargo_company']) ?>" list="cargos"><datalist id="cargos"><option value="Yurtiçi Kargo"><option value="Aras Kargo"><option value="MNG Kargo"><option value="Sürat Kargo"><option value="Özel teslimat"></datalist></div>
    <div class="field" style="margin-top:10px"><label>Takip numarası</label><input name="tracking_no" value="<?= e($o['tracking_no']) ?>"></div>
    <div class="field" style="margin-top:10px"><label>İç not</label><textarea name="admin_note"><?= e($o['admin_note']) ?></textarea></div>
    <label class="check"><input type="checkbox" name="notify_customer" value="1" checked> Durum değişince müşteriye e-posta gönder</label>
    <p class="small muted">İptal/iade seçildiğinde ürünler otomatik olarak stoğa geri döner.</p>
    <button class="btn btn-block">Kaydet</button>
    <a class="btn btn-light btn-block" style="margin-top:8px" href="/siparis/<?= e($o['order_no']) ?>" target="_blank">Müşteri görünümü ↗</a>
  </form>
</div>
