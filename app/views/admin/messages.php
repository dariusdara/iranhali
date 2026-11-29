<div class="panel"><?php if (!$items): ?><p class="muted">Mesaj yok.</p><?php endif; ?>
<?php foreach ($items as $m): ?>
<div class="msg <?= $m['status'] === 'yeni' ? 'unread' : '' ?>" id="m<?= $m['id'] ?>">
  <div class="msg-head"><b><?= e($m['name']) ?></b> <span class="status"><?= e(['iletisim' => 'İletişim', 'urun' => 'Ürün sorusu', 'evde-deneme' => 'Evde deneme', 'yikama' => 'Yıkama / tamir'][$m['type']] ?? $m['type']) ?></span> <span class="status status-<?= e($m['status']) ?>"><?= e(status_label($m['status'])) ?></span> <span class="small muted"><?= e(tr_date($m['created_at'])) ?></span></div>
  <div class="small"><?= $m['phone'] ? '<a href="tel:' . e($m['phone']) . '">' . e($m['phone']) . '</a>' : '' ?> <?= $m['email'] ? ' · <a href="mailto:' . e($m['email']) . '">' . e($m['email']) . '</a>' : '' ?><?php if ($m['product_title']): ?> · Ürün: <a href="/hali/<?= e($m['product_slug']) ?>" target="_blank"><?= e($m['product_title']) ?></a><?php endif; ?></div>
  <?php if ($m['subject']): ?><p><b><?= e($m['subject']) ?></b></p><?php endif; ?>
  <p><?= nl2br(e($m['body'])) ?></p>
  <?php if (photos_of($m)) partial('admin/_files', ['r' => $m]); ?>
  <form method="post" action="/yonetim/mesaj/<?= $m['id'] ?>" class="inline"><?= csrf_field() ?><button class="btn btn-sm btn-light" name="status" value="okundu">Okundu</button><button class="btn btn-sm btn-light" name="status" value="yanitlandi">Yanıtlandı</button><?php if ($m['phone']): ?><a class="btn btn-sm btn-wa" target="_blank" rel="noopener" href="https://wa.me/<?= e(preg_replace('/^0/', '90', preg_replace('/\D/', '', $m['phone']))) ?>">WhatsApp</a><?php endif; ?></form>
</div>
<?php endforeach; ?></div>
