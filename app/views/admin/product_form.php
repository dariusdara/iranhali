<?php $imgs = json_decode($p['images'] ?? '[]', true) ?: []; $er = fn($k) => isset($errors[$k]) ? '<span class="err">' . e($errors[$k]) . '</span>' : ''; ?>
<form method="post" action="/yonetim/urun/<?= (int) $p['id'] ?>" enctype="multipart/form-data" class="adm-form">
  <?= csrf_field() ?>
  <div class="adm-grid2">
    <div class="panel">
      <div class="fgrid">
        <div class="field full"><label>Başlık *</label><input name="title" value="<?= e($p['title']) ?>" required><?= $er('title') ?></div>
        <div class="field"><label>Menşe (şehir) *</label><input name="origin" list="origins" value="<?= e($p['origin']) ?>" required><datalist id="origins"><?php foreach (['Tebriz', 'Kaşan', 'İsfahan', 'Kum', 'Nain', 'Heriz', 'Bicar', 'Kirman', 'Meşhed', 'Şiraz', 'Ardebil', 'Kerman', 'Hamedan', 'Sarouk', 'Senneh'] as $o): ?><option value="<?= $o ?>"><?php endforeach; ?></datalist><?= $er('origin') ?></div>
        <div class="field"><label>Malzeme</label><input name="material" list="mats" value="<?= e($p['material']) ?>"><datalist id="mats"><option value="Yün"><option value="İpek"><option value="Yün + İpek"><option value="Yün + İpek (İpek Çözgü)"><option value="Yün (Doğal Boya)"><option value="Yün (Düz Dokuma)"></datalist></div>
        <div class="field"><label>En (cm) *</label><input name="width_cm" type="number" value="<?= e($p['width_cm']) ?>" required></div>
        <div class="field"><label>Boy (cm) *</label><input name="length_cm" type="number" value="<?= e($p['length_cm']) ?>"><?= $er('size') ?></div>
        <div class="field"><label>Şekil</label><select name="shape"><?php foreach (['Dikdörtgen', 'Yolluk', 'Kare', 'Yuvarlak', 'Oval'] as $s): ?><option <?= $p['shape'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Renk (filtre için)</label><input name="color" value="<?= e($p['color']) ?>" placeholder="Kırmızı, Lacivert, Krem…"></div>
        <div class="field"><label>Düğüm yoğunluğu (düğüm/m²)</label><input name="knot_density" value="<?= e($p['knot_density']) ?>" inputmode="numeric"></div>
        <div class="field"><label>Raj / La</label><input name="raj" value="<?= e($p['raj']) ?>" placeholder="50 Raj"></div>
        <div class="field"><label>Yaş</label><select name="age"><?php foreach (['Yeni', 'Yarı Antika', 'Antika'] as $s): ?><option <?= $p['age'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
        <div class="field"><label>Dokuma yılı</label><input name="year" type="number" value="<?= e($p['year']) ?>"></div>
        <div class="field"><label>Hav yüksekliği</label><input name="pile" value="<?= e($p['pile']) ?>" placeholder="6-8 mm"></div>
        <div class="field"><label>Ağırlık (kg)</label><input name="weight" value="<?= e($p['weight']) ?>"></div>
        <div class="field full"><label>Açıklama</label><textarea name="description" rows="8"><?= e($p['description']) ?></textarea></div>
        <div class="field full"><label>URL (boş bırakılırsa otomatik)</label><input name="slug" value="<?= e($p['slug']) ?>"></div>
      </div>
    </div>
    <div>
      <div class="panel">
        <div class="field"><label>Satış fiyatı (₺) *</label><input name="price" value="<?= e($p['price'] !== '' ? (string) (float) $p['price'] : '') ?>" inputmode="decimal" required><?= $er('price') ?></div>
        <div class="field" style="margin-top:10px"><label>Eski fiyat (indirim göstermek için)</label><input name="old_price" value="<?= e($p['old_price'] ? (string) (float) $p['old_price'] : '') ?>" inputmode="decimal"></div>
        <div class="field" style="margin-top:10px"><label>Stok adedi</label><input name="stock" type="number" min="0" value="<?= e($p['stock']) ?>"></div>
        <div class="field" style="margin-top:10px"><label>Durum</label><select name="status"><option value="active" <?= $p['status'] === 'active' ? 'selected' : '' ?>>Yayında</option><option value="draft" <?= $p['status'] === 'draft' ? 'selected' : '' ?>>Taslak</option></select></div>
        <label class="check"><input type="checkbox" name="featured" value="1" <?= $p['featured'] ? 'checked' : '' ?>> Ana sayfada öne çıkar</label>
        <button class="btn btn-block" style="margin-top:12px">Kaydet</button>
        <?php if ($p['id'] && !empty($p['slug'])): ?><a class="btn btn-light btn-block" style="margin-top:8px" href="/hali/<?= e($p['slug']) ?>" target="_blank">Sitede gör ↗</a><?php endif; ?>
      </div>
      <div class="panel">
        <h3>Fotoğraflar</h3>
        <p class="small muted">İlk fotoğraf kapak görselidir. Sürükleyerek sıralayın, × ile kaldırın.</p>
        <div class="img-list" data-imglist><?php foreach ($imgs as $im): ?><figure draggable="true" data-img="<?= e($im) ?>"><img src="<?= e($im) ?>" alt=""><button type="button" data-rm aria-label="Kaldır">×</button></figure><?php endforeach; ?></div>
        <textarea name="images_order" hidden data-imgorder><?= e(implode("\n", $imgs)) ?></textarea>
        <div class="field" style="margin-top:10px"><label>Yeni fotoğraf ekle (çoklu)</label><input type="file" name="new_images[]" accept="image/jpeg,image/png,image/webp" multiple></div>
      </div>
    </div>
  </div>
</form>
<?php if ($p['id']): ?><form method="post" action="/yonetim/urun/<?= (int) $p['id'] ?>/sil" data-confirm="Bu ürün silinsin mi?" style="margin-top:10px"><?= csrf_field() ?><button class="link" style="color:var(--err)">Ürünü sil</button></form><?php endif; ?>
