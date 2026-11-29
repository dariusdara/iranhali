<?php $ph = photos_of($r); if (!$ph): ?><p class="muted">Dosya gönderilmemiş.</p><?php else: ?>
<div class="img-list"><?php foreach ($ph as $f): $u = '/yonetim/dosya?p=' . rawurlencode($f['path']); $isImg = str_ends_with($f['path'], '.jpg'); ?>
<figure><?php if ($isImg): ?><a href="<?= e($u) ?>" target="_blank"><img src="<?= e($u) ?>" alt="<?= e($f['name']) ?>"></a><?php else: ?><a href="<?= e($u) ?>&indir=1" class="file"><?= e($f['name']) ?><br>(indir)</a><?php endif; ?><figcaption><a href="<?= e($u) ?>&indir=1">İndir</a></figcaption></figure>
<?php endforeach; ?></div><?php endif; ?>
