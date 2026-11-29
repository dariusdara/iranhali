<section class="page-head"><div class="wrap"><span class="eyebrow">Halı rehberi</span><h1>Bilinçli halı seçimi için rehber</h1><p>İran halısı alırken bilmeniz gerekenler, bakım önerileri ve iç mekân ipuçları.</p></div></section>
<div class="wrap" style="padding-bottom:60px"><div class="grid g3">
<?php foreach ($posts as $slug => $p): ?><a class="post-card" href="/rehber/<?= e($slug) ?>"><img src="<?= e($p['image']) ?>" alt="" loading="lazy"><div><h3><?= e($p['title']) ?></h3><p class="muted small"><?= e($p['desc']) ?></p></div></a><?php endforeach; ?>
</div></div>
