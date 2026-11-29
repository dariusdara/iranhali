<?php $max = $max ?? 8; ?>
<div class="field full<?= ferr($errors, 'photos') ?>">
  <label><?= e($label ?? 'Fotoğraf yükleyin') ?></label>
  <label class="drop" data-drop>
    <input type="file" name="photos[]" accept="image/*,.heic,.heif,application/pdf" multiple data-max="<?= (int) $max ?>">
    <b>📷 Fotoğraf seçin veya buraya sürükleyin</b><br>
    <span class="small muted"><?= e($hint ?? 'Odanızın farklı açılardan fotoğrafları, beğendiğiniz desenler veya ölçü krokisi') ?> · En fazla <?= (int) $max ?> dosya, dosya başına 15 MB (JPG, PNG, HEIC, PDF)</span>
  </label>
  <div class="previews" data-previews></div>
  <?= err($errors, 'photos') ?>
</div>
