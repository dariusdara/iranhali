<?php $o = fn($k, $d = '') => old($k, $d); ?>
<div class="wrap">
  <div class="crumbs"><a href="/">Ana sayfa</a><span>›</span><a href="/sepet">Sepet</a><span>›</span>Ödeme</div>
  <h1>Siparişi tamamla</h1>
  <?php if ($errors): ?><div class="flash flash-error">Lütfen işaretli alanları kontrol edin.</div><?php endif; ?>
  <form method="post" action="/odeme" class="cart-layout" novalidate>
    <div>
      <?= csrf_field() ?>
      <div class="box">
        <h3>1. İletişim ve teslimat bilgileri</h3>
        <div class="fgrid">
          <div class="field<?= ferr($errors, 'name') ?>"><label for="name">Ad Soyad *</label><input id="name" name="name" autocomplete="name" value="<?= e($o('name')) ?>" required><?= err($errors, 'name') ?></div>
          <div class="field<?= ferr($errors, 'phone') ?>"><label for="phone">Telefon *</label><input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="05xx xxx xx xx" value="<?= e($o('phone')) ?>" required><?= err($errors, 'phone') ?></div>
          <div class="field full<?= ferr($errors, 'email') ?>"><label for="email">E-posta *</label><input id="email" name="email" type="email" autocomplete="email" value="<?= e($o('email')) ?>" required><?= err($errors, 'email') ?></div>
          <div class="field<?= ferr($errors, 'city') ?>"><label for="city">İl *</label><select id="city" name="city" required><option value="">Seçiniz</option><?php foreach (tr_cities() as $c): ?><option <?= $o('city') === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select><?= err($errors, 'city') ?></div>
          <div class="field<?= ferr($errors, 'district') ?>"><label for="district">İlçe *</label><input id="district" name="district" value="<?= e($o('district')) ?>" required><?= err($errors, 'district') ?></div>
          <div class="field full<?= ferr($errors, 'address') ?>"><label for="address">Açık adres *</label><textarea id="address" name="address" autocomplete="street-address" required style="min-height:80px"><?= e($o('address')) ?></textarea><?= err($errors, 'address') ?></div>
          <div class="field"><label for="postal_code">Posta kodu</label><input id="postal_code" name="postal_code" value="<?= e($o('postal_code')) ?>"></div>
        </div>
      </div>
      <div class="box">
        <h3>2. Fatura bilgileri</h3>
        <div class="pay-opts" style="display:flex;gap:10px;flex-wrap:wrap">
          <label style="flex:1"><input type="radio" name="invoice_type" value="bireysel" <?= $o('invoice_type', 'bireysel') !== 'kurumsal' ? 'checked' : '' ?> data-inv> Bireysel</label>
          <label style="flex:1"><input type="radio" name="invoice_type" value="kurumsal" <?= $o('invoice_type') === 'kurumsal' ? 'checked' : '' ?> data-inv> Kurumsal</label>
        </div>
        <div class="fgrid" data-inv-bireysel>
          <div class="field"><label for="tc_no">T.C. Kimlik No (e-arşiv fatura için)</label><input id="tc_no" name="tc_no" inputmode="numeric" maxlength="11" value="<?= e($o('tc_no')) ?>"></div>
        </div>
        <div class="fgrid" data-inv-kurumsal hidden>
          <div class="field full<?= ferr($errors, 'company') ?>"><label for="company">Firma unvanı</label><input id="company" name="company" value="<?= e($o('company')) ?>"><?= err($errors, 'company') ?></div>
          <div class="field"><label for="tax_office">Vergi dairesi</label><input id="tax_office" name="tax_office" value="<?= e($o('tax_office')) ?>"></div>
          <div class="field"><label for="tax_no">Vergi no</label><input id="tax_no" name="tax_no" value="<?= e($o('tax_no')) ?>"></div>
        </div>
        <div class="field" style="margin-top:12px"><label for="note">Sipariş notu</label><textarea id="note" name="note" style="min-height:70px" placeholder="Teslimat saati tercihi vb."><?= e($o('note')) ?></textarea></div>
      </div>
      <div class="box">
        <h3>3. Ödeme yöntemi</h3>
        <?= err($errors, 'payment') ?>
        <div class="pay-opts">
          <label><input type="radio" name="payment" value="kart" <?= $o('payment', 'kart') === 'kart' ? 'checked' : '' ?>><span><b>Kredi / Banka Kartı</b><small>Tek çekim veya 12 aya varan taksit. 3D Secure ile güvenli ödeme.<?= setting('payment_test_mode') === '1' ? ' <b>(Test modu: gerçek çekim yapılmaz)</b>' : '' ?></small></span></label>
          <label><input type="radio" name="payment" value="havale" <?= $o('payment') === 'havale' ? 'checked' : '' ?>><span><b>Havale / EFT</b><small>Sipariş sonrası IBAN bilgileri gösterilir. Ödemeniz ulaştığında siparişiniz hazırlanır.</small></span></label>
          <label><input type="radio" name="payment" value="magaza" <?= $o('payment') === 'magaza' ? 'checked' : '' ?>><span><b>Mağazada ödeme / teslim</b><small>Halınızı mağazamızda görerek teslim alın ve ödeyin.</small></span></label>
        </div>
      </div>
      <div class="box">
        <label class="check<?= ferr($errors, 'agree_terms') ?>"><input type="checkbox" name="agree_terms" value="1" <?= $o('agree_terms') ? 'checked' : '' ?>> <span><a href="/sayfa/on-bilgilendirme" target="_blank">Ön Bilgilendirme Formu</a>'nu ve <a href="/sayfa/mesafeli-satis" target="_blank">Mesafeli Satış Sözleşmesi</a>'ni okudum, onaylıyorum. *</span></label><?= err($errors, 'agree_terms') ?>
        <label class="check"><input type="checkbox" name="agree_kvkk" value="1" <?= $o('agree_kvkk') ? 'checked' : '' ?>> <span><a href="/sayfa/kvkk" target="_blank">KVKK Aydınlatma Metni</a>'ni okudum. *</span></label><?= err($errors, 'agree_kvkk') ?>
      </div>
    </div>
    <?php partial('_summary', ['lines' => $lines, 't' => $t, 'showItems' => true, 'slot' => '<button class="btn btn-block btn-gold" style="margin-top:14px">Siparişi onayla</button><p class="small muted center" style="margin-top:10px">🔒 Bilgileriniz SSL ile korunur</p>']); ?>
  </form>
  <form id="coupon-form" hidden method="post" action="/sepet/kupon"><?= csrf_field() ?></form>
</div>
