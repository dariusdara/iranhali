<div class="wrap" style="max-width:560px;padding:40px 20px 70px">
  <h1>Sipariş takibi</h1>
  <p class="muted">Sipariş numaranızı ve siparişte kullandığınız e-posta adresini ya da telefon numarasını girin.</p>
  <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form">
    <?= csrf_field() ?>
    <div class="field"><label for="no">Sipariş numarası</label><input id="no" name="no" placeholder="IH2611..." value="<?= e($_GET['no'] ?? '') ?>" required></div>
    <div class="field" style="margin-top:12px"><label for="ct">E-posta veya telefon</label><input id="ct" name="contact" required></div>
    <button class="btn btn-block" style="margin-top:16px">Sorgula</button>
  </form>
</div>
