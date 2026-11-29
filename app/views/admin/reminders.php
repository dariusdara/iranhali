<div class="bar"><div class="tabsbar"><a href="/yonetim/hatirlatmalar" class="<?= $show ? '' : 'on' ?>">Bekleyenler</a><a href="/yonetim/hatirlatmalar?goster=tamam" class="<?= $show ? 'on' : '' ?>">Tamamlananlar</a></div><a class="btn btn-sm btn-light" href="/yonetim/musteriler">Müşteriler</a></div>
<div class="panel"><?php if (!$items): ?><p class="muted"><?= $show ? 'Tamamlanan hatırlatma yok.' : 'Bekleyen hatırlatma yok. Müşteri kartından not eklerken tarih seçerek hatırlatma oluşturabilirsiniz.' ?></p><?php else: ?>
<table class="tbl"><thead><tr><th>Müşteri</th><th>Tarih</th><th>Not</th><th></th></tr></thead><tbody>
<?php foreach ($items as $n): $late = !$show && substr($n['remind_at'], 0, 10) <= date('Y-m-d'); ?><tr>
  <td><a href="/yonetim/musteri/<?= $n['customer_id'] ?>"><b><?= e($n['name']) ?></b></a><br><span class="small muted"><?= e($n['phone']) ?></span></td>
  <td><span class="status <?= $late ? 'status-iptal' : 'status-beklemede' ?>"><?= e(tr_date($n['remind_at'], strlen($n['remind_at']) > 10)) ?></span><br><span class="small muted"><?= e(crm_note_kinds()[$n['kind']] ?? '') ?></span></td>
  <td><?= nl2br(e($n['body'])) ?></td>
  <td><form method="post" action="/yonetim/not/<?= $n['id'] ?>/tamam"><?= csrf_field() ?><input type="hidden" name="back" value="/yonetim/hatirlatmalar<?= $show ? '?goster=tamam' : '' ?>"><button class="btn btn-sm btn-light"><?= $show ? 'Geri al' : '✓ Tamamlandı' ?></button></form></td>
</tr><?php endforeach; ?></tbody></table><?php endif; ?></div>
