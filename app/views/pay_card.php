<div class="wrap" style="padding:30px 20px 70px">
  <div class="card-form">
    <h1 style="font-size:2rem">Kart ile ödeme</h1>
    <p class="muted">Sipariş <b><?= e($o['order_no']) ?></b> · Ödenecek tutar <b><?= money($o['total']) ?></b></p>
    <?php if (setting('payment_test_mode') === '1'): ?>
    <div class="flash flash-info small"><b>Test modu.</b> Gerçek çekim yapılmaz. Başarılı ödeme: <code>4242 4242 4242 4242</code> · Reddedilen kart: <code>4000 0000 0000 0002</code> · SKT: ileri bir tarih (ör. 12/30) · CVC: 123</div>
    <?php endif; ?>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <div class="cc-visual"><span style="font-family:var(--serif);font-size:1.4rem"><?= e(setting('site_name')) ?></span><span data-cc-num>•••• •••• •••• ••••</span><span style="font-size:.9rem" data-cc-name>AD SOYAD</span></div>
    <form method="post" class="form" autocomplete="off">
      <?= csrf_field() ?>
      <div class="fgrid">
        <div class="field full"><label for="cn">Kart üzerindeki isim</label><input id="cn" name="card_name" required data-cc-name-in></div>
        <div class="field full"><label for="cc">Kart numarası</label><input id="cc" name="card_number" inputmode="numeric" maxlength="23" placeholder="0000 0000 0000 0000" required data-cc-in></div>
        <div class="field"><label for="ce">Son kullanma (AA/YY)</label><input id="ce" name="card_exp" placeholder="12/30" maxlength="5" required data-exp-in></div>
        <div class="field"><label for="cv">CVC</label><input id="cv" name="card_cvc" inputmode="numeric" maxlength="4" placeholder="123" required></div>
        <div class="field full"><label for="ins">Taksit</label><select id="ins" name="installment"><?php foreach ([1, 2, 3, 6, 9, 12] as $n): ?><option value="<?= $n ?>"><?= $n === 1 ? 'Tek çekim' : "$n taksit" ?> – <?= money(ceil($o['total'] / $n)) ?><?= $n > 1 ? ' x ' . $n : '' ?></option><?php endforeach; ?></select></div>
      </div>
      <button class="btn btn-gold btn-block" style="margin-top:18px"><?= money($o['total']) ?> öde</button>
      <p class="small muted center" style="margin-top:10px">🔒 Kart bilgileriniz sitemizde saklanmaz.</p>
    </form>
    <p class="center small"><a href="/siparis/<?= e($o['order_no']) ?>">Daha sonra öde / sipariş detayı</a></p>
  </div>
</div>
