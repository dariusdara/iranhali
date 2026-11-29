<div class="adm-grid2">
  <div class="panel"><h2>Kuponlar</h2>
    <table class="tbl"><tr><th>Kod</th><th>İndirim</th><th>Durum</th><th></th></tr>
    <?php foreach ($items as $c): ?><tr><td><b><?= e($c['code']) ?></b></td><td>%<?= (float) $c['percent'] ?></td><td><?= $c['active'] ? 'Aktif' : 'Pasif' ?></td><td><form method="post" class="inline"><?= csrf_field() ?><button class="link" name="toggle" value="<?= $c['id'] ?>"><?= $c['active'] ? 'Pasifleştir' : 'Aktifleştir' ?></button> · <button class="link" name="delete" value="<?= $c['id'] ?>" style="color:var(--err)">Sil</button></form></td></tr><?php endforeach; ?></table>
    <form method="post" class="inline" style="margin-top:14px"><?= csrf_field() ?><input name="code" placeholder="KOD" required><input name="percent" type="number" step="0.5" min="1" max="90" placeholder="%" required style="width:80px"><button class="btn btn-sm">Ekle</button></form>
  </div>
  <div class="panel"><h2>Bülten aboneleri (<?= count($subs) ?>)</h2>
    <?php if (!$subs): ?><p class="muted">Henüz abone yok.</p><?php else: ?><textarea readonly rows="10" style="width:100%"><?= e(implode(', ', array_column($subs, 'email'))) ?></textarea><?php endif; ?>
  </div>
</div>
