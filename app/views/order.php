<?php $steps = ['odeme_bekleniyor' => 'Sipariş alındı', 'odendi' => 'Ödeme onaylandı', 'hazirlaniyor' => 'Hazırlanıyor', 'kargoda' => 'Kargoda', 'teslim_edildi' => 'Teslim edildi'];
$idx = array_search($o['status'], array_keys($steps), true); ?>
<div class="wrap" style="padding-bottom:60px;max-width:900px">
  <div style="text-align:center;padding:30px 0 10px">
    <?php if ($o['status'] === 'iptal'): ?><h1>Sipariş iptal edildi</h1>
    <?php else: ?><div style="font-size:48px;color:var(--ok)">✓</div><h1>Teşekkürler, siparişiniz alındı</h1><?php endif; ?>
    <p>Sipariş numaranız: <b><?= e($o['order_no']) ?></b> · <span class="status status-<?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></p>
  </div>
  <?php if ($o['status'] !== 'iptal' && $idx !== false): ?>
  <div class="box"><ol class="timeline"><?php $i = 0; foreach ($steps as $k => $label): ?><li class="<?= $i <= $idx ? 'done' : '' ?>"><?= e($label) ?></li><?php $i++; endforeach; ?></ol>
  <?php if ($o['tracking_no']): ?><p class="center" style="margin-top:16px">Kargo: <b><?= e($o['cargo_company']) ?></b> · Takip no: <b><?= e($o['tracking_no']) ?></b></p><?php endif; ?></div>
  <?php endif; ?>
  <?php if ($o['payment_status'] !== 'odendi' && $o['status'] !== 'iptal'): ?>
    <?php if ($o['payment_method'] === 'havale'): ?>
    <div class="box" style="border-color:var(--gold)">
      <h3>Havale / EFT bilgileri</h3>
      <p>Siparişinizin hazırlanması için <b><?= money($o['total']) ?></b> tutarını aşağıdaki hesaba gönderin. Açıklamaya mutlaka <b><?= e($o['order_no']) ?></b> yazınız.</p>
      <table class="specs"><tr><th>Banka</th><td><?= e(setting('bank_name')) ?></td></tr><tr><th>Alıcı</th><td><?= e(setting('bank_holder')) ?></td></tr><tr><th>IBAN</th><td><b><?= e(setting('iban')) ?></b> <button class="link small" type="button" data-copy="<?= e(str_replace(' ', '', setting('iban'))) ?>">Kopyala</button></td></tr><tr><th>Açıklama</th><td><?= e($o['order_no']) ?></td></tr></table>
    </div>
    <?php elseif ($o['payment_method'] === 'kart'): ?>
    <div class="box"><p>Ödemeniz henüz tamamlanmadı.</p><a class="btn btn-gold" href="/odeme/kart/<?= e($o['order_no']) ?>">Kartla ödemeyi tamamla</a></div>
    <?php else: ?>
    <div class="box"><p>Halınızı mağazamızda görerek teslim alabilirsiniz. Randevu için sizi arayacağız.</p><p class="muted"><?= e(setting('address')) ?> · <?= e(setting('working_hours')) ?></p></div>
    <?php endif; ?>
  <?php endif; ?>
  <div class="box">
    <h3>Sipariş detayı</h3>
    <table class="specs">
      <?php foreach ($items as $it): ?><tr><th><?= e($it['title']) ?><br><span class="small"><?= e($it['details']) ?></span></th><td style="text-align:right"><?= (int) $it['qty'] ?> × <?= money($it['price']) ?></td></tr><?php endforeach; ?>
      <tr><th>Ara toplam</th><td style="text-align:right"><?= money($o['subtotal']) ?></td></tr>
      <?php if ($o['discount'] > 0): ?><tr><th>İndirim (<?= e($o['coupon']) ?>)</th><td style="text-align:right">−<?= money($o['discount']) ?></td></tr><?php endif; ?>
      <tr><th>Kargo</th><td style="text-align:right"><?= $o['shipping'] > 0 ? money($o['shipping']) : 'Ücretsiz' ?></td></tr>
      <tr><th><b>Toplam</b></th><td style="text-align:right"><b><?= money($o['total']) ?></b></td></tr>
      <tr><th>Ödeme</th><td style="text-align:right"><?= e(payment_label($o['payment_method'])) ?><?= $o['card_last4'] ? ' (**** ' . e($o['card_last4']) . ')' : '' ?></td></tr>
    </table>
    <h3>Teslimat adresi</h3>
    <p><?= e($o['customer_name']) ?><br><?= nl2br(e($o['address'])) ?><br><?= e($o['district']) ?> / <?= e($o['city']) ?><br><?= e($o['phone']) ?> · <?= e($o['email']) ?></p>
  </div>
  <p class="center"><a class="btn btn-wa" href="<?= e(wa_link('Merhaba, ' . $o['order_no'] . ' numaralı siparişim hakkında yazıyorum.')) ?>" target="_blank" rel="noopener">Siparişim hakkında WhatsApp'tan yaz</a> <a class="btn btn-light" href="/halilar">Alışverişe devam</a></p>
</div>
