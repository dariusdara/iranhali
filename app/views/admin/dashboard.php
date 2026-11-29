<div class="kpis">
  <a href="/yonetim/siparisler" class="kpi"><span>Bugünkü sipariş</span><b><?= $stats['orders_today'] ?></b></a>
  <a href="/yonetim/rapor" class="kpi"><span>Bu ay ödenen ciro</span><b><?= money($stats['revenue_month']) ?></b></a>
  <a href="/yonetim/rapor" class="kpi"><span>Bu ay komisyon (%<?= e(setting('commission_rate')) ?>)</span><b><?= money($stats['commission_month']) ?></b></a>
  <a href="/yonetim/siparisler" class="kpi"><span>İşlem bekleyen sipariş</span><b><?= $stats['pending_orders'] ?></b></a>
  <a href="/yonetim/ozel-olcu?durum=yeni" class="kpi"><span>Yeni özel ölçü talebi</span><b><?= $stats['new_custom'] ?></b></a>
  <a href="/yonetim/ic-mimarlik?durum=yeni" class="kpi"><span>Yeni iç mimarlık talebi</span><b><?= $stats['new_design'] ?></b></a>
  <a href="/yonetim/mesajlar" class="kpi"><span>Okunmamış mesaj</span><b><?= $stats['new_msgs'] ?></b></a>
  <a href="/yonetim/urunler" class="kpi"><span>Satıştaki halı / stok değeri</span><b><?= $stats['active_products'] ?> · <?= money($stats['stock_value']) ?></b></a>
</div>
<?php if ($reminders): ?><section class="panel rem-panel"><div class="bar" style="margin-bottom:8px"><h2 style="margin:0">Hatırlatmalar (bugün ve yarın)</h2><a class="small" href="/yonetim/hatirlatmalar">Tümü →</a></div>
  <?php foreach ($reminders as $n): $late = substr($n['remind_at'], 0, 10) <= date('Y-m-d'); ?><div class="rem"><span class="status <?= $late ? 'status-iptal' : 'status-beklemede' ?>"><?= e(tr_date($n['remind_at'], strlen($n['remind_at']) > 10)) ?></span> <a href="/yonetim/musteri/<?= $n['customer_id'] ?>"><b><?= e($n['name']) ?></b></a> · <?= e(mb_strimwidth($n['body'], 0, 100, '…')) ?></div><?php endforeach; ?>
</section><?php endif; ?>
<div class="ledger-strip"><a href="/yonetim/muhasebe">Bu ay muhasebe: <b class="pos">+<?= money($ledgerMonth['gelir']) ?></b> gelir · <b class="neg">−<?= money($ledgerMonth['gider']) ?></b> gider · Net <b><?= money($ledgerMonth['gelir'] - $ledgerMonth['gider']) ?></b> →</a></div>
<div class="adm-grid">
  <section class="panel"><h2>Son siparişler</h2>
    <?php if (!$orders): ?><p class="muted">Henüz sipariş yok.</p><?php else: ?>
    <table class="tbl"><tr><th>No</th><th>Müşteri</th><th>Tutar</th><th>Durum</th></tr>
    <?php foreach ($orders as $o): ?><tr><td><a href="/yonetim/siparis/<?= $o['id'] ?>"><?= e($o['order_no']) ?></a><br><span class="small muted"><?= e(tr_date($o['created_at'])) ?></span></td><td><?= e($o['customer_name']) ?></td><td><?= money($o['total']) ?></td><td><span class="status status-<?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td></tr><?php endforeach; ?></table><?php endif; ?>
  </section>
  <section class="panel"><h2>Özel ölçü talepleri</h2>
    <?php if (!$custom): ?><p class="muted">Henüz talep yok.</p><?php else: ?>
    <table class="tbl"><?php foreach ($custom as $r): ?><tr><td><a href="/yonetim/ozel-olcu/<?= $r['id'] ?>"><?= e($r['ref']) ?></a><br><span class="small muted"><?= e($r['name']) ?></span></td><td><?= e(custom_size_text($r)) ?><br><span class="small muted"><?= e($r['quality_name']) ?></span></td><td><span class="status status-<?= e($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td></tr><?php endforeach; ?></table><?php endif; ?>
    <h2 style="margin-top:20px">İç mimarlık talepleri</h2>
    <?php if (!$design): ?><p class="muted">Henüz talep yok.</p><?php else: ?>
    <table class="tbl"><?php foreach ($design as $r): ?><tr><td><a href="/yonetim/ic-mimarlik/<?= $r['id'] ?>"><?= e($r['ref']) ?></a><br><span class="small muted"><?= e($r['name']) ?></span></td><td><?= e(design_packages()[$r['package']][0] ?? $r['package']) ?><br><span class="small muted"><?= e($r['preferred_date']) ?> <?= e($r['preferred_time']) ?></span></td><td><span class="status status-<?= e($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td></tr><?php endforeach; ?></table><?php endif; ?>
  </section>
  <section class="panel"><h2>En çok incelenen halılar</h2>
    <table class="tbl"><?php foreach ($top as $t): ?><tr><td><a href="/hali/<?= e($t['slug']) ?>" target="_blank"><?= e($t['title']) ?></a></td><td><?= (int) $t['views'] ?> görüntülenme</td></tr><?php endforeach; ?></table>
  </section>
</div>
