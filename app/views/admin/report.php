<div class="kpis">
  <div class="kpi"><span>Komisyon oranı</span><b>%<?= e((string) $rate) ?></b></div>
  <div class="kpi"><span>Toplam ödenen ciro</span><b><?= money(array_sum(array_column($months, 'total'))) ?></b></div>
  <div class="kpi"><span>Toplam komisyon</span><b><?= money(array_sum(array_column($months, 'total')) * $rate / 100) ?></b></div>
  <div class="kpi"><span>Ödeme bekleyen tutar</span><b><?= money($pending) ?></b></div>
</div>
<div class="adm-grid2">
  <div class="panel"><h2>Aylık satışlar</h2>
    <?php if (!$months): ?><p class="muted">Henüz ödenmiş sipariş yok.</p><?php else: ?>
    <table class="tbl"><tr><th>Ay</th><th>Sipariş</th><th>Ciro</th><th>Komisyon</th><th>Satıcıya kalan</th></tr>
    <?php foreach ($months as $m): $c = $m['total'] * $rate / 100; ?><tr><td><?= e($m['ym']) ?></td><td><?= (int) $m['n'] ?></td><td><?= money($m['total']) ?></td><td><b><?= money($c) ?></b></td><td><?= money($m['total'] - $c) ?></td></tr><?php endforeach; ?></table><?php endif; ?>
    <p class="small muted">Yalnızca ödemesi alınmış ve iptal/iade olmayan siparişler dahildir. Oranı Ayarlar'dan değiştirebilirsiniz.</p>
  </div>
  <div class="panel"><h2>Menşeye göre satış</h2>
    <?php if (!$byOrigin): ?><p class="muted">Veri yok.</p><?php else: ?><table class="tbl"><?php foreach ($byOrigin as $b): ?><tr><td><?= e($b['origin'] ?? 'Özel ölçü') ?></td><td><?= (int) $b['n'] ?> adet</td><td><?= money($b['total']) ?></td></tr><?php endforeach; ?></table><?php endif; ?>
  </div>
</div>
