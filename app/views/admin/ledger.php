<?php [$y, $mo] = explode('-', $m); $prev = date('Y-m', mktime(0, 0, 0, (int) $mo - 1, 1, (int) $y)); $next = date('Y-m', mktime(0, 0, 0, (int) $mo + 1, 1, (int) $y));
$aylar = ['01' => 'Ocak', '02' => 'Şubat', '03' => 'Mart', '04' => 'Nisan', '05' => 'Mayıs', '06' => 'Haziran', '07' => 'Temmuz', '08' => 'Ağustos', '09' => 'Eylül', '10' => 'Ekim', '11' => 'Kasım', '12' => 'Aralık'];
$ayAd = fn($ym) => ($aylar[substr($ym, 5, 2)] ?? '') . ' ' . substr($ym, 0, 4); $all = ($_GET['ay'] ?? '') === 'tumu'; ?>
<div class="bar">
  <div class="month-nav"><a class="btn btn-sm btn-light" href="?ay=<?= $prev ?>" aria-label="Önceki ay">‹</a><b><?= $all ? 'Tüm kayıtlar' : e($ayAd($m)) ?></b><a class="btn btn-sm btn-light" href="?ay=<?= $next ?>" aria-label="Sonraki ay">›</a><a class="small" href="?ay=tumu">Tümü</a></div>
  <div class="inline"><a class="btn btn-sm btn-light" href="/yonetim/muhasebe.csv?<?= e(http_build_query($_GET)) ?>">Excel'e aktar (CSV)</a><a class="btn btn-sm" href="#yeni-kayit">+ Gelir / gider ekle</a></div>
</div>
<div class="kpis">
  <div class="kpi"><span><?= e($ayAd($m)) ?> gelir</span><b class="pos"><?= money($kpi['gelir']) ?></b></div>
  <div class="kpi"><span><?= e($ayAd($m)) ?> gider</span><b class="neg"><?= money($kpi['gider']) ?></b></div>
  <div class="kpi"><span>Net (gelir − gider)</span><b class="<?= $kpi['net'] < 0 ? 'neg' : 'pos' ?>"><?= money($kpi['net']) ?></b></div>
  <a class="kpi" href="#borclular"><span>Açık alacak (müşteri borçları)</span><b><?= money($kpi['receivable']) ?></b></a>
</div>

<div class="adm-grid2">
  <div>
    <section class="panel">
      <div class="bar" style="margin-bottom:6px"><h2 style="margin:0">Kayıtlar</h2>
        <form method="get" class="inline"><input type="hidden" name="ay" value="<?= e($_GET['ay'] ?? $m) ?>">
          <select name="tur" onchange="this.form.submit()"><option value="">Tüm türler</option><?php foreach (ledger_kinds() as $k => $l): ?><option value="<?= $k ?>" <?= ($_GET['tur'] ?? '') === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
          <input name="q" placeholder="Açıklama, belge, müşteri" value="<?= e($_GET['q'] ?? '') ?>"><button class="btn btn-sm btn-light">Filtrele</button></form>
      </div>
      <?php if (!$entries): ?><p class="muted">Bu dönem için kayıt yok.</p><?php else: ?>
      <div class="tbl-wrap"><table class="tbl"><thead><tr><th>Tarih</th><th>Kategori</th><th>Müşteri / açıklama</th><th>Ödeme</th><th style="text-align:right">Tutar</th></tr></thead><tbody>
      <?php foreach ($entries as $l): ?><tr>
        <td><?= e(tr_date($l['entry_date'], false)) ?></td>
        <td><a href="/yonetim/muhasebe/kayit/<?= $l['id'] ?>"><?= e($l['category']) ?></a><br><span class="status status-<?= $l['kind'] === 'gelir' ? 'odendi' : ($l['kind'] === 'gider' ? 'iptal' : 'beklemede') ?>"><?= e(ledger_kinds()[$l['kind']] ?? $l['kind']) ?></span><?= $l['auto'] ? ' <span class="small muted">otomatik</span>' : '' ?></td>
        <td><?= $l['customer_id'] ? '<a href="/yonetim/musteri/' . (int) $l['customer_id'] . '">' . e($l['customer_name']) . '</a><br>' : '' ?><span class="small muted"><?= e(trim(($l['doc_no'] ? $l['doc_no'] . ' · ' : '') . $l['description'], ' ·')) ?></span></td>
        <td><?= e(ledger_methods()[$l['method']] ?? '') ?></td>
        <td style="text-align:right" class="<?= $l['kind'] === 'gider' ? 'neg' : ($l['kind'] === 'gelir' ? 'pos' : '') ?>"><b><?= $l['kind'] === 'gider' ? '−' : '' ?><?= money($l['amount']) ?></b></td>
      </tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
    </section>

    <section class="panel" id="yeni-kayit">
      <h2>Gelir / gider ekle</h2>
      <p class="small muted" style="margin-top:-6px">Ödenen online siparişler gelir olarak, iptal edilen ödenmiş siparişler iade gideri olarak otomatik eklenir. Mağaza satışları, kapora, yıkama ücretleri ve tüm giderleri buradan girin.</p>
      <form method="post" action="/yonetim/muhasebe/kayit" class="fgrid"><?= csrf_field() ?><input type="hidden" name="back" value="/yonetim/muhasebe?ay=<?= e($m) ?>">
        <?php partial('admin/_ledger_fields', ['customers' => $customers]); ?>
        <div class="full"><button class="btn">Kaydet</button></div>
      </form>
    </section>
  </div>

  <div>
    <section class="panel"><h2>Kategori dağılımı</h2>
      <?php if (!$byCat): ?><p class="muted">Bu ay kayıt yok.</p><?php else: $max = max(array_map(fn($r) => (float) $r['total'], $byCat)) ?: 1; ?>
      <?php foreach (['gelir' => 'Gelirler', 'gider' => 'Giderler'] as $k => $lab): $rowsK = array_filter($byCat, fn($r) => $r['kind'] === $k); if (!$rowsK) continue; ?>
        <h3 class="small muted" style="text-transform:uppercase;letter-spacing:.08em;margin:12px 0 6px"><?= $lab ?></h3>
        <?php foreach ($rowsK as $r): ?><div class="catbar"><div class="catbar-top"><span><?= e($r['category']) ?></span><b><?= money($r['total']) ?></b></div><div class="catbar-track"><i class="<?= $k ?>" style="width:<?= max(2, round((float) $r['total'] / $max * 100)) ?>%"></i></div></div><?php endforeach; ?>
      <?php endforeach; endif; ?>
    </section>
    <section class="panel"><h2>Aylık özet</h2>
      <?php if (!$months): ?><p class="muted">Henüz kayıt yok.</p><?php else: ?>
      <table class="tbl"><thead><tr><th>Ay</th><th>Gelir</th><th>Gider</th><th>Net</th></tr></thead><tbody>
      <?php foreach ($months as $r): $net = (float) $r['gelir'] - (float) $r['gider']; ?><tr><td><a href="?ay=<?= e($r['ym']) ?>"><?= e($ayAd($r['ym'])) ?></a></td><td><?= money($r['gelir']) ?></td><td><?= money($r['gider']) ?></td><td class="<?= $net < 0 ? 'neg' : 'pos' ?>"><b><?= money($net) ?></b></td></tr><?php endforeach; ?>
      </tbody></table><?php endif; ?>
    </section>
    <section class="panel" id="borclular"><h2>Borçlu müşteriler</h2>
      <?php if (!$debtors): ?><p class="muted">Açık alacak yok.</p><?php else: ?>
      <table class="tbl"><thead><tr><th>Müşteri</th><th>Bakiye</th></tr></thead><tbody><?php foreach ($debtors as $d): ?><tr><td><a href="/yonetim/musteri/<?= $d['id'] ?>"><?= e($d['name']) ?></a><br><span class="small muted"><?= e($d['phone']) ?></span></td><td class="neg"><b><?= money($d['balance']) ?></b></td></tr><?php endforeach; ?></tbody></table>
      <p class="small muted" style="margin:10px 0 0">Ödemesi alınmamış siparişler toplamı: <?= money($kpi['unpaid_orders']) ?></p><?php endif; ?>
    </section>
    <p class="small muted">Not: Bu bölüm iç takip içindir. Resmî e-fatura / e-arşiv için mali müşavir veya Paraşüt gibi bir e-fatura servisi gerekir; CSV çıktısını muhasebecinize iletebilirsiniz.</p>
  </div>
</div>
