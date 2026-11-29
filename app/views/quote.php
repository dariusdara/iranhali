<?php $photos = photos_of($r); ?>
<div class="wrap" style="max-width:860px;padding:30px 20px 70px">
  <div class="crumbs"><a href="/">Ana sayfa</a><span>›</span><a href="/ozel-olcu">Özel Ölçü</a><span>›</span>Talep <?= e($r['ref']) ?></div>
  <h1>Özel ölçü talebiniz</h1>
  <p>Talep no: <b><?= e($r['ref']) ?></b> · <span class="status status-<?= e($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></p>
  <?php if ($r['status'] === 'yeni' || $r['status'] === 'inceleniyor'): ?>
    <div class="flash flash-success">Talebiniz alındı. Uzmanımız en geç 1 iş günü içinde sizinle iletişime geçecek ve kesin teklifi bu sayfada da göreceksiniz. Bu sayfanın bağlantısını saklayabilirsiniz.</div>
  <?php endif; ?>
  <?php if ($r['status'] === 'teklif_verildi'): ?>
  <div class="box" style="border:2px solid var(--gold)">
    <h2>Teklifimiz: <?= money($r['offer_price']) ?></h2>
    <?php if ($r['offer_days']): ?><p>Tahmini teslim süresi: <b><?= (int) $r['offer_days'] ?> gün</b></p><?php endif; ?>
    <?php if ($r['offer_note']): ?><p><?= nl2br(e($r['offer_note'])) ?></p><?php endif; ?>
    <form method="post" action="/teklif/<?= e($r['token']) ?>/kabul"><?= csrf_field() ?><button class="btn btn-gold">Teklifi kabul et ve siparişi tamamla</button> <a class="btn btn-wa" href="<?= e(wa_link('Merhaba, ' . $r['ref'] . ' numaralı teklifim hakkında görüşmek istiyorum.')) ?>" target="_blank" rel="noopener">Görüşmek istiyorum</a></form>
  </div>
  <?php elseif ($r['status'] === 'onaylandi' || $r['status'] === 'uretimde' || $r['status'] === 'tamamlandi'): ?>
  <div class="flash flash-success">Teklifinizi onayladınız. <?= $r['status'] === 'uretimde' ? 'Halınız dokunuyor.' : '' ?></div>
  <?php endif; ?>
  <div class="box">
    <h3>Talep detayları</h3>
    <table class="specs">
      <tr><th>Kalite</th><td><?= e($r['quality_name']) ?></td></tr>
      <tr><th>Ölçü</th><td><?= e(custom_size_text($r)) ?></td></tr>
      <tr><th>Desen</th><td><?= e($r['design_pref']) ?></td></tr>
      <?php if ($r['color_pref']): ?><tr><th>Renk tercihi</th><td><?= e($r['color_pref']) ?></td></tr><?php endif; ?>
      <tr><th>Tahmini fiyat</th><td><?= money($r['estimate']) ?></td></tr>
      <tr><th>Gönderilen dosya</th><td><?= count($photos) ?> adet</td></tr>
      <tr><th>Tarih</th><td><?= e(tr_date($r['created_at'])) ?></td></tr>
    </table>
  </div>
</div>
