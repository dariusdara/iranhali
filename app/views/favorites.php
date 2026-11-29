<div class="wrap" style="padding-bottom:60px">
  <div class="crumbs"><a href="/">Ana sayfa</a><span>›</span>Favorilerim</div>
  <h1>Favorilerim</h1>
  <?php if (!$items): ?><div class="empty"><h3>Henüz favori halınız yok</h3><p class="muted">Beğendiğiniz halılardaki ♡ simgesine dokunarak buraya ekleyebilirsiniz.</p><a class="btn" href="/halilar">Halılara göz at</a></div>
  <?php else: ?><div class="grid products g4"><?php foreach ($items as $p) partial('_card', ['p' => $p]); ?></div><?php endif; ?>
</div>
