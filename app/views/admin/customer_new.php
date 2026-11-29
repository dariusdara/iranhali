<form method="post" class="panel" style="max-width:760px">
  <?= csrf_field() ?>
  <p class="muted small" style="margin-top:0">Online sipariş, talep ve mesaj gönderen müşteriler otomatik eklenir. Buradan mağazaya gelen veya telefonla ulaşan müşterileri ekleyebilirsiniz.</p>
  <?php partial('admin/_customer_form', []); ?>
  <div style="margin-top:16px;display:flex;gap:8px"><button class="btn">Müşteriyi kaydet</button><a class="btn btn-light" href="/yonetim/musteriler">Vazgeç</a></div>
</form>
