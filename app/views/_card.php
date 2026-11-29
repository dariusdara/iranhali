<?php $imgs = product_images($p); $off = discount_pct($p); $isFav = in_array((int) $p['id'], favorites(), true); ?>
<article class="card">
  <?php if ($p['stock'] < 1): ?><span class="tag tag-sold">Satıldı</span><?php elseif ($off): ?><span class="tag">%<?= $off ?> indirim</span><?php elseif ($p['age'] !== 'Yeni'): ?><span class="tag"><?= e($p['age']) ?></span><?php endif; ?>
  <button class="fav-btn <?= $isFav ? 'on' : '' ?>" data-fav="<?= (int) $p['id'] ?>" aria-label="Favorilere ekle" aria-pressed="<?= $isFav ? 'true' : 'false' ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7.5-4.6-9.5-9.3C1 8 3.5 4 7.3 4c2 0 3.6 1 4.7 2.6C13.1 5 14.7 4 16.7 4 20.5 4 23 8 21.5 11.7 19.5 16.4 12 21 12 21z"/></svg></button>
  <a class="card-img" href="<?= e(product_url($p)) ?>">
    <img src="<?= e($imgs[0] ?? '/assets/img/placeholder.svg') ?>" alt="<?= e($p['title'] . ' ' . product_size($p)) ?>" loading="lazy" width="600" height="750">
    <?php if (isset($imgs[1])): ?><img class="alt" src="<?= e($imgs[1]) ?>" alt="" loading="lazy"><?php endif; ?>
  </a>
  <div class="card-body">
    <span class="card-origin"><?= e($p['origin']) ?></span>
    <a class="card-title" href="<?= e(product_url($p)) ?>"><?= e($p['title']) ?></a>
    <span class="card-meta"><?= e(product_size($p)) ?> · <?= e($p['material']) ?></span>
    <div class="price"><b><?= money($p['price']) ?></b><?php if ($off): ?><s><?= money($p['old_price']) ?></s><?php endif; ?></div>
  </div>
</article>
