<section class="wrap" style="padding:70px 20px;text-align:center;max-width:720px">
  <div style="font-size:54px;color:var(--ok)">✓</div>
  <h1><?= e($title) ?></h1>
  <?php if (!empty($ref)): ?><p>Talep numaranız: <b><?= e($ref) ?></b></p><?php endif; ?>
  <p class="muted"><?= e($message) ?></p>
  <p><a class="btn" href="/halilar">Halıları incele</a> <a class="btn btn-wa" href="<?= e(wa_link('Merhaba, ' . ($ref ?? '') . ' numaralı talebim hakkında yazıyorum.')) ?>" target="_blank" rel="noopener">WhatsApp'tan yazın</a></p>
</section>
