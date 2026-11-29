<?php $wa = preg_replace('/\D/', '', (string) $c['phone']); if (str_starts_with($wa, '0')) $wa = '9' . $wa; elseif (strlen($wa) === 10) $wa = '90' . $wa; ?>
<div class="cust-head panel">
  <div>
    <div class="small muted"><?= e(crm_sources()[$c['source']] ?? $c['source']) ?> · Kayıt: <?= e(tr_date($c['created_at'], false)) ?></div>
    <div class="cust-contact">
      <?php if ($c['phone']): ?><a href="tel:<?= e(preg_replace('/\s/', '', $c['phone'])) ?>">📞 <?= e($c['phone']) ?></a><a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">💬 WhatsApp</a><?php endif; ?>
      <?php if ($c['email']): ?><a href="mailto:<?= e($c['email']) ?>">✉ <?= e($c['email']) ?></a><?php endif; ?>
      <?php if ($c['city']): ?><span>📍 <?= e($c['city']) ?></span><?php endif; ?>
    </div>
    <?php if ($tags = customer_tags($c)): ?><div style="margin-top:6px"><?php foreach ($tags as $t): ?><span class="chip"><?= e($t) ?></span> <?php endforeach; ?></div><?php endif; ?>
  </div>
  <div class="cust-stats">
    <div><span>Sipariş</span><b><?= $stats['orders'] ?></b></div>
    <div><span>Ödenen</span><b><?= money($stats['spent']) ?></b></div>
    <div><span>Açık bakiye</span><b class="<?= $bal['balance'] > 0.009 ? 'neg' : '' ?>"><?= money(max(0, $bal['balance'])) ?></b></div>
  </div>
</div>

<div class="adm-grid2">
  <div>
    <section class="panel">
      <h2>Not veya hatırlatma ekle</h2>
      <form method="post" action="/yonetim/musteri/<?= $c['id'] ?>/not" class="fgrid">
        <?= csrf_field() ?>
        <div class="field"><label>Tür</label><select name="kind"><?php foreach (crm_note_kinds() as $k => $l): ?><option value="<?= $k ?>"><?= e($l) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Hatırlatma tarihi (isteğe bağlı)</label><input type="datetime-local" name="remind_at"></div>
        <div class="field full"><label>Not</label><textarea name="body" rows="3" style="min-height:80px" placeholder="Örn: Salon 4×5 m, krem zemin Kaşan arıyor. Cumartesi tekrar ara."></textarea></div>
        <div class="full"><button class="btn btn-sm">Kaydet</button></div>
      </form>
    </section>
    <section class="panel">
      <h2>Geçmiş</h2>
      <?php if (!$timeline): ?><p class="muted">Henüz kayıt yok.</p><?php else: ?>
      <ol class="tl">
        <?php foreach ($timeline as $t): ?>
        <li class="tl-<?= e(isset($t['note']) ? 'note' : strtolower(str_replace(' ', '', $t['type']))) ?>">
          <div class="tl-head"><span class="tl-type"><?= e($t['type']) ?></span><span class="small muted"><?= e(tr_date($t['at'], !str_ends_with((string) $t['at'], '00:00:00'))) ?></span></div>
          <?php if (isset($t['note'])): $n = $t['note']; ?>
            <div class="tl-body"><?= nl2br(e($n['body'])) ?></div>
            <div class="tl-foot small muted"><?= e($n['author']) ?>
              <?php if ($n['remind_at']): ?> · Hatırlatma: <span class="status <?= $n['done'] ? 'status-odendi' : (substr($n['remind_at'], 0, 10) <= date('Y-m-d') ? 'status-iptal' : 'status-beklemede') ?>"><?= e(tr_date($n['remind_at'], strlen($n['remind_at']) > 10)) ?><?= $n['done'] ? ' ✓' : '' ?></span>
              <form method="post" action="/yonetim/not/<?= $n['id'] ?>/tamam" class="inline-form"><?= csrf_field() ?><button class="link"><?= $n['done'] ? 'Geri al' : 'Tamamlandı' ?></button></form><?php endif; ?>
              <form method="post" action="/yonetim/not/<?= $n['id'] ?>/sil" class="inline-form" data-confirm="Not silinsin mi?"><?= csrf_field() ?><button class="link">Sil</button></form>
            </div>
          <?php else: ?>
            <div class="tl-body"><a href="<?= e($t['url']) ?>"><b><?= e($t['title']) ?></b></a><?php if ($t['meta']): ?><br><span class="small muted"><?= e($t['meta']) ?></span><?php endif; ?></div>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ol><?php endif; ?>
    </section>
  </div>

  <div>
    <section class="panel">
      <h2>Cari hesap</h2>
      <table class="tbl kv">
        <tr><td>Toplam borçlandırma</td><td><?= money($bal['charged']) ?></td></tr>
        <tr><td>Toplam tahsilat</td><td><?= money($bal['paid']) ?></td></tr>
        <tr><td><b>Bakiye</b></td><td><b class="<?= $bal['balance'] > 0.009 ? 'neg' : '' ?>"><?= $bal['balance'] > 0.009 ? money($bal['balance']) . ' borçlu' : ($bal['balance'] < -0.009 ? money(-$bal['balance']) . ' alacaklı' : 'Kapalı') ?></b></td></tr>
      </table>
      <?php if ($openOrders): ?><p class="small" style="margin:10px 0 0">Ödemesi bekleyen: <?php foreach ($openOrders as $o): ?><a href="/yonetim/siparis/<?= $o['id'] ?>"><?= e($o['order_no']) ?></a> (<?= money($o['total']) ?>) <?php endforeach; ?></p><?php endif; ?>
      <details class="mini-form" <?= $bal['balance'] > 0.009 ? 'open' : '' ?>><summary>Tahsilat veya borç kaydı ekle</summary>
        <form method="post" action="/yonetim/muhasebe/kayit" class="fgrid" style="margin-top:12px">
          <?= csrf_field() ?><input type="hidden" name="customer_id" value="<?= $c['id'] ?>"><input type="hidden" name="back" value="/yonetim/musteri/<?= $c['id'] ?>">
          <div class="field"><label>Tür</label><select name="kind" data-kind><option value="gelir">Tahsilat (gelir)</option><option value="borc">Borç kaydı (veresiye)</option></select></div>
          <div class="field"><label>Tutar (₺)</label><input name="amount" inputmode="decimal" required placeholder="<?= $bal['balance'] > 0.009 ? e(number_format($bal['balance'], 0, ',', '.')) : '0' ?>"></div>
          <div class="field"><label>Kategori</label><select name="category" data-cat><?php foreach (ledger_categories() as $k => $cats) foreach ($cats as $cat): ?><option data-k="<?= $k ?>" <?= $k !== 'gelir' ? 'hidden' : '' ?> <?= $cat === 'Cari tahsilat' ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></div>
          <div class="field"><label>Ödeme şekli</label><select name="method"><?php foreach (ledger_methods() as $k => $l): ?><option value="<?= $k ?>"><?= e($l) ?></option><?php endforeach; ?></select></div>
          <div class="field"><label>Tarih</label><input type="date" name="entry_date" value="<?= date('Y-m-d') ?>"></div>
          <div class="field"><label>Belge no</label><input name="doc_no" placeholder="Fatura / makbuz no"></div>
          <div class="field full"><label>Açıklama</label><input name="description"></div>
          <div class="full"><button class="btn btn-sm">Kaydet</button></div>
        </form>
      </details>
    </section>
    <?php if ($reminders): ?><section class="panel"><h2>Bekleyen hatırlatmalar</h2>
      <?php foreach ($reminders as $n): ?><div class="rem"><span class="status <?= substr($n['remind_at'], 0, 10) <= date('Y-m-d') ? 'status-iptal' : 'status-beklemede' ?>"><?= e(tr_date($n['remind_at'], strlen($n['remind_at']) > 10)) ?></span> <?= e(mb_strimwidth($n['body'], 0, 90, '…')) ?></div><?php endforeach; ?>
    </section><?php endif; ?>
    <section class="panel">
      <details <?= empty($c['phone']) && empty($c['email']) ? 'open' : '' ?>><summary><h2 style="display:inline">Müşteri bilgileri</h2></summary>
        <form method="post" style="margin-top:14px"><?= csrf_field() ?><?php partial('admin/_customer_form', ['c' => $c]); ?><div style="margin-top:14px"><button class="btn btn-sm">Bilgileri kaydet</button></div></form>
        <form method="post" action="/yonetim/musteri/<?= $c['id'] ?>/sil" data-confirm="Müşteri kaydı silinsin mi?" style="margin-top:10px"><?= csrf_field() ?><button class="link small" style="color:var(--err)">Müşteriyi sil</button></form>
      </details>
      <?php if ($c['notes']): ?><p class="small" style="margin:12px 0 0;white-space:pre-line"><?= e($c['notes']) ?></p><?php endif; ?>
    </section>
  </div>
</div>
