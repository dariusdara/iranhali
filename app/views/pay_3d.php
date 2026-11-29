<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>3D Secure Doğrulama</title><meta name="robots" content="noindex">
<style>body{font-family:system-ui,sans-serif;background:#eef1f5;margin:0;display:grid;place-items:center;min-height:100vh}.b{background:#fff;max-width:380px;width:92%;border-radius:12px;padding:26px;box-shadow:0 10px 40px rgba(0,0,0,.1)}h1{font-size:18px;margin:0 0 4px}table{width:100%;font-size:14px;margin:16px 0}td{padding:4px 0}td:last-child{text-align:right;font-weight:600}input{width:100%;padding:12px;font-size:20px;letter-spacing:6px;text-align:center;border:1px solid #ccc;border-radius:8px;box-sizing:border-box}button{width:100%;margin-top:12px;padding:12px;border:0;border-radius:8px;background:#1a4fa0;color:#fff;font-size:16px;cursor:pointer}.e{color:#b00020;font-size:14px}.t{background:#fff3cd;padding:8px;border-radius:6px;font-size:13px}</style></head>
<body><div class="b">
<h1>Örnek Banka – 3D Secure</h1><div style="color:#666;font-size:13px">Simülasyon ekranı</div>
<table><tr><td>İşyeri</td><td><?= e(setting('site_name')) ?></td></tr><tr><td>Tutar</td><td><?= money($o['total']) ?></td></tr><tr><td>Kart</td><td>**** <?= e($last4) ?></td></tr></table>
<p class="t">Test modu: SMS kodu olarak <b>123456</b> girin.</p>
<?php if ($error): ?><p class="e"><?= e($error) ?></p><?php endif; ?>
<form method="post"><?= csrf_field() ?><input name="code" inputmode="numeric" maxlength="6" autofocus placeholder="••••••" aria-label="SMS doğrulama kodu"><button>Onayla</button></form>
</div></body></html>
