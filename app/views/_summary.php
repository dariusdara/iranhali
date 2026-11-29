<aside class="summary">
  <h3>Sipariş özeti</h3>
  <?php if (!empty($showItems)): foreach ($lines as $l): ?>
    <div class="mini"><img src="<?= e($l['image']) ?>" alt=""><div><b><?= e($l['title']) ?></b><br><span class="muted"><?= e($l['details']) ?></span><br><?= (int) $l['qty'] ?> × <?= money($l['price']) ?></div></div>
  <?php endforeach; endif; ?>
  <div class="row"><span>Ara toplam</span><span><?= money($t['subtotal']) ?></span></div>
  <?php if ($t['discount'] > 0): ?><div class="row" style="color:var(--ok)"><span>İndirim (<?= e($t['coupon']) ?>)</span><span>−<?= money($t['discount']) ?></span></div><?php endif; ?>
  <div class="row"><span>Kargo (sigortalı)</span><span><?= $t['shipping'] > 0 ? money($t['shipping']) : 'Ücretsiz' ?></span></div>
  <div class="row total"><span>Toplam</span><span><?= money($t['total']) ?></span></div>
  <p class="small muted">KDV dahildir.</p>
  <form method="post" action="/sepet/kupon" class="coupon"><?= csrf_field() ?><input name="coupon" placeholder="Kupon kodu" value="<?= e($t['coupon'] ?? '') ?>" aria-label="Kupon kodu"><button class="btn btn-sm btn-light">Uygula</button></form>
  <?php if (empty($t['coupon'])): ?><p class="small muted" style="margin-top:6px">İlk alışverişe özel: <b>HOSGELDIN5</b></p><?php endif; ?>
  <?= $slot ?? '' ?>
</aside>
