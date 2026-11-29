<form method="post" class="panel" style="max-width:760px">
  <?= csrf_field() ?>
  <?php if ($l['auto']): ?><div class="flash flash-info small" style="margin:0 0 14px">Bu kayıt <?= $order ? '<a href="/yonetim/siparis/' . (int) $order['id'] . '">' . e($order['order_no']) . '</a> siparişinden' : 'bir siparişten' ?> otomatik oluşturuldu. Tutarı, tarihi ve kategoriyi düzeltebilirsiniz; silmek için siparişin durumunu değiştirin.</div><?php endif; ?>
  <div class="fgrid"><?php partial('admin/_ledger_fields', ['l' => $l, 'customers' => $customers]); ?></div>
  <div style="margin-top:16px;display:flex;gap:8px;flex-wrap:wrap"><button class="btn">Kaydet</button><a class="btn btn-light" href="/yonetim/muhasebe?ay=<?= e(substr((string) $l['entry_date'], 0, 7)) ?>">Geri</a></div>
</form>
<?php if (!$l['auto']): ?><form method="post" action="/yonetim/muhasebe/kayit/<?= $l['id'] ?>/sil" data-confirm="Kayıt silinsin mi?"><?= csrf_field() ?><button class="link small" style="color:var(--err)">Kaydı sil</button></form><?php endif; ?>
