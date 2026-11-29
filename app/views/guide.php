<section class="page-head"><div class="wrap"><div class="crumbs" style="padding:0 0 10px"><a href="/">Ana sayfa</a><span>›</span><a href="/rehber">Rehber</a></div><h1><?= e($post['title']) ?></h1><p><?= e($post['desc']) ?></p></div></section>
<div class="wrap"><article class="prose"><?= $post['html'] ?>
<div class="box" style="margin-top:30px;text-align:center"><h3>Size uygun halıyı birlikte seçelim</h3><p class="muted">İç mimarlarımızdan ücretsiz online danışmanlık alın.</p><a class="btn" href="/ic-mimarlik">Ücretsiz danışmanlık</a> <a class="btn btn-outline" href="/halilar">Koleksiyon</a></div>
<h3 style="margin-top:30px">Diğer yazılar</h3><ul><?php foreach ($posts as $s => $p) if ($s !== $slug): ?><li><a href="/rehber/<?= e($s) ?>"><?= e($p['title']) ?></a></li><?php endif; ?></ul>
</article></div>
