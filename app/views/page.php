<section class="page-head"><div class="wrap"><div class="crumbs" style="padding:0 0 10px"><a href="/">Ana sayfa</a><span>›</span><?= e($page['title']) ?></div><h1><?= e($page['title']) ?></h1><?php if (!empty($page['desc'])): ?><p><?= e($page['desc']) ?></p><?php endif; ?></div></section>
<div class="wrap"><article class="prose"><?= $page['html'] ?></article></div>
