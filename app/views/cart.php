<div class="wrap">
  <div class="crumbs"><a href="/">Ana sayfa</a><span>›</span>Sepetim</div>
  <h1>Sepetim</h1>
  <?php if (!$lines): ?>
    <div class="empty" style="margin-bottom:60px"><h3>Sepetiniz boş</h3><p class="muted">Koleksiyonumuzdaki el dokuma halıları keşfedin.</p><a class="btn" href="/halilar">Alışverişe başla</a></div>
  <?php else: ?>
  <div class="cart-layout">
    <form method="post" action="/sepet/guncelle">
      <?= csrf_field() ?>
      <?php foreach ($lines as $l): ?>
      <div class="cart-line">
        <a href="<?= e($l['url']) ?>"><img src="<?= e($l['image']) ?>" alt="<?= e($l['title']) ?>"></a>
        <div><a href="<?= e($l['url']) ?>"><b><?= e($l['title']) ?></b></a><div class="small muted"><?= e($l['details']) ?></div><div><?= money($l['price']) ?></div></div>
        <div style="text-align:right">
          <?php if ($l['max'] > 1): ?><input class="qty" type="number" name="qty[<?= e($l['key']) ?>]" value="<?= (int) $l['qty'] ?>" min="1" max="<?= (int) $l['max'] ?>" aria-label="Adet"><?php else: ?><span class="small muted">Tek parça</span><?php endif; ?>
          <div><b><?= money($l['price'] * $l['qty']) ?></b></div>
          <button class="link small" name="remove" value="<?= e($l['key']) ?>">Kaldır</button>
        </div>
      </div>
      <?php endforeach; ?>
      <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap"><a href="/halilar" class="btn btn-light">← Alışverişe devam</a><button class="btn btn-light">Sepeti güncelle</button></div>
    </form>
    <form id="coupon-form" hidden method="post" action="/sepet/kupon"><?= csrf_field() ?></form>
    <?php partial('_summary', ['lines' => $lines, 't' => $t, 'slot' => '<a class="btn btn-block" style="margin-top:14px" href="/odeme">Ödemeye geç</a><p class="small muted center" style="margin-top:10px">🔒 256-bit SSL ile güvenli ödeme</p>']); ?>
  </div>
  <?php endif; ?>
</div>
