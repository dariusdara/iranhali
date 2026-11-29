<?php
$qs = function (array $over = []) { $q = array_merge($_GET, $over); unset($q['sayfa']); foreach ($over as $k => $v) if ($v === null) unset($q[$k]); return http_build_query($q); };
$checked = fn($col, $v) => in_array($v, (array) ($f[$col] ?? []), true) ? 'checked' : '';
$active = [];
foreach (['origin', 'material', 'color', 'shape', 'age'] as $col) foreach ((array) $f[$col] as $v) if (is_string($v) && !$originRow) $active[] = $v;
if ($f['size']) $active[] = size_groups()[$f['size']][0] ?? '';
if ($f['min_price'] || $f['max_price']) $active[] = 'Fiyat: ' . ($f['min_price'] ?: 0) . ' – ' . ($f['max_price'] ?: '∞');
if ($f['sale']) $active[] = 'İndirimde';
$action = $originRow ? '/koleksiyon/' . slugify($originRow['origin']) : '/halilar';
?>
<div class="wrap">
  <div class="crumbs"><a href="/">Ana sayfa</a><span>›</span><a href="/halilar">İran Halıları</a><?php if ($originRow): ?><span>›</span><?= e($originRow['origin']) ?><?php endif; ?></div>
  <h1><?= e($title) ?></h1>
  <?php if ($originRow): ?><p class="muted" style="max-width:780px"><?= e(origin_intro($originRow['origin'])) ?></p><?php endif; ?>
</div>
<div class="wrap cat">
  <form class="filters" method="get" action="<?= e($action) ?>" data-filters id="filters">
    <div style="display:flex;justify-content:space-between;align-items:center"><b>Filtrele</b><button type="button" class="link filter-toggle" data-close-filters>Kapat ✕</button></div>
    <?php if ($f['q']): ?><input type="hidden" name="q" value="<?= e($f['q']) ?>"><?php endif; ?>
    <?php if (!$originRow): ?>
    <h4>Menşe</h4>
    <?php foreach (origins() as $o): ?><label><input type="checkbox" name="origin[]" value="<?= e($o['origin']) ?>" <?= $checked('origin', $o['origin']) ?>> <?= e($o['origin']) ?> <span class="muted small">(<?= (int) $o['c'] ?>)</span></label><?php endforeach; ?>
    <?php endif; ?>
    <h4>Ebat</h4>
    <?php foreach (size_groups() as $k => [$label]): ?><label><input type="radio" name="size" value="<?= $k ?>" <?= $f['size'] === $k ? 'checked' : '' ?>> <?= e($label) ?></label><?php endforeach; ?>
    <label><input type="radio" name="size" value="" <?= !$f['size'] ? 'checked' : '' ?>> Tümü</label>
    <h4>Genişlik / Uzunluk (cm)</h4>
    <div class="row2"><input type="number" name="min_w" placeholder="En min" value="<?= e($f['min_w']) ?>" min="0"><input type="number" name="max_w" placeholder="En max" value="<?= e($f['max_w']) ?>" min="0"></div>
    <div class="row2" style="margin-top:6px"><input type="number" name="min_l" placeholder="Boy min" value="<?= e($f['min_l']) ?>" min="0"><input type="number" name="max_l" placeholder="Boy max" value="<?= e($f['max_l']) ?>" min="0"></div>
    <h4>Fiyat (₺)</h4>
    <div class="row2"><input type="number" name="min_price" placeholder="En az" value="<?= e($f['min_price']) ?>" min="0" step="1000"><input type="number" name="max_price" placeholder="En çok" value="<?= e($f['max_price']) ?>" min="0" step="1000"></div>
    <h4>Malzeme</h4>
    <?php foreach (filter_values('material') as $v): ?><label><input type="checkbox" name="material[]" value="<?= e($v) ?>" <?= $checked('material', $v) ?>> <?= e($v) ?></label><?php endforeach; ?>
    <h4>Renk</h4>
    <?php foreach (filter_values('color') as $v): ?><label><input type="checkbox" name="color[]" value="<?= e($v) ?>" <?= $checked('color', $v) ?>> <?= e($v) ?></label><?php endforeach; ?>
    <h4>Şekil</h4>
    <?php foreach (filter_values('shape') as $v): ?><label><input type="checkbox" name="shape[]" value="<?= e($v) ?>" <?= $checked('shape', $v) ?>> <?= e($v) ?></label><?php endforeach; ?>
    <h4>Yaş</h4>
    <?php foreach (filter_values('age') as $v): ?><label><input type="checkbox" name="age[]" value="<?= e($v) ?>" <?= $checked('age', $v) ?>> <?= e($v) ?></label><?php endforeach; ?>
    <h4>Diğer</h4>
    <label><input type="checkbox" name="sale" value="1" <?= $f['sale'] ? 'checked' : '' ?>> Sadece indirimdekiler</label>
    <input type="hidden" name="sort" value="<?= e($f['sort']) ?>">
    <div style="display:flex;gap:8px;margin-top:16px"><button class="btn btn-sm" style="flex:1">Uygula</button><a class="btn btn-sm btn-light" href="<?= e($action) ?>">Temizle</a></div>
  </form>

  <div>
    <div class="cat-top">
      <div><button type="button" class="btn btn-sm btn-light filter-toggle" data-open-filters>☰ Filtrele</button> <span class="muted"><?= (int) $res['total'] ?> halı<span class="hide-sm"> bulundu</span></span></div>
      <form method="get" action="<?= e($action) ?>">
        <?php foreach ($_GET as $k => $v) { if ($k === 'sort' || $k === 'sayfa') continue; foreach ((array) $v as $vv) if (is_string($vv)) echo '<input type="hidden" name="' . e($k) . (is_array($v) ? '[]' : '') . '" value="' . e($vv) . '">'; } ?>
        <select name="sort" onchange="this.form.submit()" aria-label="Sırala">
          <?php foreach (['' => 'Önerilen', 'new' => 'En yeni', 'price_asc' => 'Fiyat: Artan', 'price_desc' => 'Fiyat: Azalan', 'size_desc' => 'Ebat: Büyükten küçüğe', 'knot_desc' => 'Düğüm yoğunluğu', 'popular' => 'En çok incelenen'] as $k => $v): ?>
          <option value="<?= $k ?>" <?= $f['sort'] === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>
    <?php if ($active): ?><div class="chips"><?php foreach ($active as $a): ?><span class="chip"><?= e($a) ?></span><?php endforeach; ?> <a class="small" href="<?= e($action) ?>">Filtreleri temizle</a></div><?php endif; ?>
    <?php if (!$res['items']): ?>
      <div class="empty"><h3>Aradığınız kriterlerde halı bulunamadı</h3><p class="muted">Filtreleri genişletebilir ya da tam istediğiniz ölçüde halıyı size özel dokutabilirsiniz.</p><a class="btn" href="/ozel-olcu">Özel ölçü halı</a></div>
    <?php else: ?>
      <div class="grid products g3"><?php foreach ($res['items'] as $p) partial('_card', ['p' => $p]); ?></div>
      <?php if ($res['pages'] > 1): ?>
      <nav class="pager" aria-label="Sayfalar"><?php for ($i = 1; $i <= $res['pages']; $i++): ?><?php if ($i === $res['page']): ?><span class="on"><?= $i ?></span><?php else: ?><a href="?<?= e($qs()) ?>&sayfa=<?= $i ?>"><?= $i ?></a><?php endif; ?><?php endfor; ?></nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
