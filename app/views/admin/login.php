<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Yönetim girişi</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime(ROOT . '/assets/css/style.css') ?>"></head>
<body style="background:var(--wine);display:grid;place-items:center;min-height:100vh;padding:20px">
<form method="post" action="/yonetim/giris" class="form" style="width:100%;max-width:380px">
  <h1 style="font-size:2rem;margin-bottom:4px"><?= e(setting('site_name')) ?></h1><p class="muted">Yönetim paneli girişi</p>
  <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <div class="field"><label for="em">E-posta</label><input id="em" name="email" type="email" autocomplete="username" required autofocus></div>
  <div class="field" style="margin-top:12px"><label for="pw">Şifre</label><input id="pw" name="password" type="password" autocomplete="current-password" required></div>
  <button class="btn btn-block" style="margin-top:18px">Giriş yap</button>
  <p class="small center" style="margin-top:14px"><a href="/">← Siteye dön</a></p>
</form></body></html>
