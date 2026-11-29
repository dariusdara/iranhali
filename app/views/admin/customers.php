<div class="kpis">
  <div class="kpi"><span>Toplam müşteri</span><b><?= $stats['count'] ?></b></div>
  <div class="kpi"><span>Satın alan müşteri</span><b><?= $stats['buyers'] ?></b></div>
  <div class="kpi"><span>Bu ay yeni</span><b><?= $stats['new_month'] ?></b></div>
  <a class="kpi" href="/yonetim/hatirlatmalar"><span>Bugün / geciken hatırlatma</span><b><?= $stats['due'] ?></b></a>
</div>
<div class="bar">
  <form method="get" class="inline">
    <input name="q" placeholder="Ad, telefon, e-posta, firma" value="<?= e($_GET['q'] ?? '') ?>">
    <select name="sirala" onchange="this.form.submit()"><?php foreach (['son' => 'Son işlem', 'harcama' => 'En çok harcayan', 'bakiye' => 'Açık bakiye', 'ad' => 'Ada göre'] as $k => $l): ?><option value="<?= $k ?>" <?= ($_GET['sirala'] ?? '') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
    <?php if (!empty($_GET['etiket'])): ?><input type="hidden" name="etiket" value="<?= e($_GET['etiket']) ?>"><?php endif; ?>
    <button class="btn btn-sm btn-light">Ara</button>
  </form>
  <div class="inline"><a class="btn btn-sm btn-light" href="/yonetim/musteriler.csv?<?= e(http_build_query($_GET)) ?>">Excel'e aktar (CSV)</a><a class="btn btn-sm" href="/yonetim/musteri/yeni">+ Yeni müşteri</a></div>
</div>
<?php if ($tags): ?><div class="tabsbar" style="margin-bottom:14px"><a href="/yonetim/musteriler" class="<?= empty($_GET['etiket']) ? 'on' : '' ?>">Tümü</a><?php foreach ($tags as $t => $n): ?><a href="?etiket=<?= e(rawurlencode($t)) ?>" class="<?= ($_GET['etiket'] ?? '') === $t ? 'on' : '' ?>"><?= e($t) ?> <span class="muted"><?= $n ?></span></a><?php endforeach; ?></div><?php endif; ?>
<div class="panel"><?php if (!$items): ?><p class="muted">Müşteri bulunamadı.</p><?php else: ?><div class="tbl-wrap"><table class="tbl">
<thead><tr><th>Müşteri</th><th>İletişim</th><th>Sipariş</th><th>Harcama</th><th>Açık bakiye</th><th>Son işlem</th><th>Hatırlatma</th></tr></thead><tbody>
<?php foreach ($items as $c): ?><tr>
  <td><a href="/yonetim/musteri/<?= $c['id'] ?>"><b><?= e($c['name']) ?></b></a><br><span class="small muted"><?= e(crm_sources()[$c['source']] ?? $c['source']) ?><?= $c['city'] ? ' · ' . e($c['city']) : '' ?></span><?php foreach (customer_tags($c) as $t): ?> <span class="chip"><?= e($t) ?></span><?php endforeach; ?></td>
  <td><?= e($c['phone']) ?><br><span class="small muted"><?= e($c['email']) ?></span></td>
  <td><?= (int) $c['order_count'] ?><?= $c['req_count'] ? '<br><span class="small muted">' . (int) $c['req_count'] . ' talep</span>' : '' ?></td>
  <td><?= money($c['spent']) ?></td>
  <td><?= (float) $c['balance'] > 0.009 ? '<b style="color:var(--err)">' . money($c['balance']) . '</b>' : '<span class="muted">—</span>' ?></td>
  <td><?= e(tr_date($c['last_at'], false)) ?></td>
  <td><?php if ($c['next_remind']): $late = substr($c['next_remind'], 0, 10) <= date('Y-m-d'); ?><span class="status <?= $late ? 'status-iptal' : 'status-beklemede' ?>"><?= e(tr_date($c['next_remind'], strlen($c['next_remind']) > 10)) ?></span><?php else: ?><span class="muted">—</span><?php endif; ?></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php $pages = (int) ceil($total / $per); if ($pages > 1): ?><div class="tabsbar" style="margin-top:14px"><?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $page ? 'on' : '' ?>" href="?<?= e(http_build_query(['sayfa' => $i] + $_GET)) ?>"><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
<?php endif; ?></div>
