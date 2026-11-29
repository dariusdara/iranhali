<?php
// Yasal metinler şablon niteliğindedir; yayına almadan önce şirket bilgileriyle doldurulmalı ve bir hukukçuya kontrol ettirilmelidir.
$co = e(setting('company_title'));
$addr = e(setting('address'));
$mail = e(setting('email'));
$tel = e(setting('phone'));
$mersis = e(setting('mersis'));
$site = e(setting('site_name'));
$fee = money(setting('shipping_fee'));
$free = money(setting('free_shipping_over'));

return [
'hakkimizda' => ['title' => 'Hakkımızda', 'desc' => 'Üç kuşaktır İran halısıyla yaşayan bir aile işletmesi.', 'html' => <<<HTML
<p>$site, İran'ın köklü dokuma merkezleriyle doğrudan çalışan, el dokuması halıya gönül vermiş bir aile işletmesidir. Tebriz'in atölyelerinden Kum'un ipek tezgâhlarına, Nain'in ince dokumalarından Kaşkay göçerlerinin Gabbeh'lerine kadar her halıyı yerinde seçiyor, aracı olmadan evinize ulaştırıyoruz.</p>
<h2>Neden bizden almalısınız?</h2>
<ul>
<li><b>Orijinallik garantisi:</b> Her halı menşe, malzeme ve düğüm yoğunluğunu belgeleyen sertifikayla teslim edilir.</li>
<li><b>Doğru bilgi:</b> Ürün sayfalarındaki ölçü, düğüm ve malzeme bilgileri tek tek ölçülerek girilir.</li>
<li><b>Evde deneme:</b> Halının mekânınızda nasıl durduğunu görmeden karar vermenizi istemeyiz.</li>
<li><b>Özel üretim:</b> Aradığınız ölçü yoksa, anlaşmalı atölyelerimizde size özel dokutuyoruz.</li>
<li><b>Ömür boyu destek:</b> Bizden aldığınız halılar için indirimli el yıkama, saçak ve kenar tamiri.</li>
</ul>
<h2>İç mimarlık ekibimiz</h2>
<p>Halı seçimini mekânın bütününden ayrı düşünmüyoruz. İç mimarlarımız renk, ışık ve ölçek analizleriyle halının odanızla uyumunu garanti altına alır; dilerseniz komple iç mimari proje hizmeti de sunarız.</p>
<h2>Şirket bilgileri</h2>
<p>$co<br>Adres: $addr<br>Telefon: $tel · E-posta: $mail<br>MERSİS No: $mersis</p>
HTML],

'sss' => ['title' => 'Sıkça Sorulan Sorular', 'desc' => 'Sipariş, kargo, iade ve halı bakımıyla ilgili merak edilenler.', 'html' => <<<HTML
<div class="faq">
<details open><summary>Halılarınız orijinal mi?</summary><p>Evet. Satışını yaptığımız tüm halılar İran'da el ile dokunmuştur ve menşe, malzeme ve düğüm yoğunluğu bilgilerini içeren orijinallik sertifikasıyla gönderilir.</p></details>
<details><summary>Fotoğraftaki halı ile gelen halı aynı mı?</summary><p>El dokuması halılar tek ve benzersizdir; satın aldığınız halı fotoğraftaki halının kendisidir. Ekran ayarlarına bağlı olarak renklerde küçük farklılıklar olabilir. Dilerseniz WhatsApp üzerinden gün ışığında çekilmiş video isteyebilirsiniz.</p></details>
<details><summary>Evde deneme nasıl çalışır?</summary><p>İstanbul içinde beğendiğiniz en fazla 3 halıyı uzmanımız ücretsiz olarak evinize getirir. Ürün sayfasındaki "Evde deneme talebi" formunu doldurmanız yeterlidir.</p></details>
<details><summary>Kargo ücreti ne kadar?</summary><p>$free ve üzeri siparişlerde sigortalı kargo ücretsizdir. Altındaki siparişlerde kargo ücreti $fee'dir.</p></details>
<details><summary>Taksit yapılıyor mu?</summary><p>Kredi kartlarına 12 aya varan taksit imkânı sunuyoruz. Taksit seçenekleri ödeme adımında gösterilir.</p></details>
<details><summary>İade edebilir miyim?</summary><p>Hazır halılarda teslimden itibaren 14 gün içinde koşulsuz iade hakkınız vardır. Kişiye özel üretilen halılar cayma hakkı kapsamı dışındadır. Ayrıntılar için <a href="/sayfa/iade-degisim">İade ve Değişim</a> sayfamıza bakın.</p></details>
<details><summary>Raj ve La ne demek?</summary><p>Raj, 7 cm'lik bir uzunluktaki düğüm sayısını ifade eden, özellikle Tebriz halılarında kullanılan bir kalite ölçüsüdür. La ise Nain halılarında çözgü ipliğinin kat sayısıdır; 9 La en ince kalitedir.</p></details>
<details><summary>Halımı nasıl temizlemeliyim?</summary><p>Haftalık olarak hav yönünde süpürün, lekeleri ovalamadan kurulayın ve 2–3 yılda bir profesyonel el yıkaması yaptırın. <a href="/rehber/iran-halisi-bakimi">Bakım rehberimiz</a></p></details>
</div>
HTML],

'kvkk' => ['title' => 'KVKK Aydınlatma Metni', 'desc' => '6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında aydınlatma metni.', 'html' => <<<HTML
<p>$co ("Şirket") olarak, 6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca veri sorumlusu sıfatıyla kişisel verilerinizi aşağıda açıklanan kapsamda işlemekteyiz.</p>
<h2>1. İşlenen kişisel veriler</h2>
<ul><li><b>Kimlik:</b> ad, soyad, T.C. kimlik numarası (fatura için)</li><li><b>İletişim:</b> telefon, e-posta, teslimat ve fatura adresi</li><li><b>Müşteri işlem:</b> sipariş, talep, randevu ve yazışma kayıtları</li><li><b>Görsel veriler:</b> özel ölçü, iç mimarlık veya iletişim formlarıyla tarafımıza ilettiğiniz mekân/halı fotoğrafları</li><li><b>İşlem güvenliği:</b> IP adresi, oturum ve çerez kayıtları</li><li><b>Finans:</b> ödeme durumu ve kartın son 4 hanesi (kart bilgileriniz tarafımızca saklanmaz, ödeme kuruluşu tarafından işlenir)</li></ul>
<h2>2. İşleme amaçları</h2>
<p>Siparişlerinizin alınması, ödemenin tahsili, teslimatı, faturalandırılması; özel ölçü teklif ve üretim süreçlerinin yürütülmesi; iç mimarlık danışmanlığı ve randevu hizmetlerinin sunulması; talep ve şikâyetlerin yönetimi; yasal yükümlülüklerin yerine getirilmesi; açık rızanız olması halinde kampanya ve bülten gönderimi.</p>
<h2>3. Hukuki sebepler</h2>
<p>KVKK m.5/2 (c) sözleşmenin kurulması ve ifası, (ç) hukuki yükümlülüğün yerine getirilmesi, (f) meşru menfaat ve pazarlama iletişimi için m.5/1 açık rıza.</p>
<h2>4. Aktarım</h2>
<p>Kişisel verileriniz yalnızca hizmetin gerektirdiği ölçüde kargo şirketleri, ödeme kuruluşları, barındırma (hosting) hizmet sağlayıcıları, mali müşavir ve yetkili kamu kurumları ile paylaşılır.</p>
<h2>5. Saklama süresi</h2>
<p>Veriler, ilgili mevzuatta öngörülen süreler (ör. Vergi Usul Kanunu kapsamında 10 yıl) ve işleme amacının gerektirdiği süre boyunca saklanır; süre sonunda silinir, yok edilir veya anonim hale getirilir. Gönderdiğiniz fotoğraflar, talebin sonuçlanmasından itibaren en geç 2 yıl içinde silinir.</p>
<h2>6. Haklarınız</h2>
<p>KVKK m.11 uyarınca verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, düzeltilmesini veya silinmesini isteme, itiraz etme ve zararın giderilmesini talep etme haklarına sahipsiniz. Başvurularınızı $mail adresine veya $addr adresine yazılı olarak iletebilirsiniz.</p>
HTML],

'gizlilik-cerez' => ['title' => 'Gizlilik ve Çerez Politikası', 'html' => <<<HTML
<p>$site olarak gizliliğinize önem veriyoruz. Bu politika, sitemizi kullanırken hangi bilgilerin toplandığını ve çerezlerin nasıl kullanıldığını açıklar.</p>
<h2>Çerezler</h2>
<table><tr><th>Çerez</th><th>Tür</th><th>Amaç</th><th>Süre</th></tr>
<tr><td>ih_sess</td><td>Zorunlu</td><td>Oturum, sepet, favoriler ve güvenlik (CSRF) yönetimi</td><td>Oturum</td></tr>
<tr><td>ih_cookie_ok</td><td>Zorunlu</td><td>Çerez bildiriminin kapatıldığını hatırlamak</td><td>1 yıl (tarayıcı depolama)</td></tr></table>
<p>Sitemizde reklam veya üçüncü taraf takip çerezi kullanılmamaktadır. İleride analitik araçlar eklenirse bu sayfa güncellenecek ve onayınız alınacaktır.</p>
<h2>Güvenlik</h2>
<p>Sitemizle aranızdaki iletişim SSL ile şifrelenir. Kart bilgileriniz sunucularımızda saklanmaz.</p>
<p>Ayrıntılı bilgi için <a href="/sayfa/kvkk">KVKK Aydınlatma Metni</a>'ni inceleyebilirsiniz.</p>
HTML],

'mesafeli-satis' => ['title' => 'Mesafeli Satış Sözleşmesi', 'html' => <<<HTML
<h2>Madde 1 – Taraflar</h2>
<p><b>SATICI:</b> $co · Adres: $addr · Telefon: $tel · E-posta: $mail · MERSİS: $mersis</p>
<p><b>ALICI:</b> Sipariş sırasında bilgileri girilen kişi.</p>
<h2>Madde 2 – Konu</h2>
<p>İşbu sözleşmenin konusu, ALICI'nın SATICI'ya ait internet sitesinden elektronik ortamda siparişini verdiği ürünün satışı ve teslimi ile ilgili olarak 6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği hükümleri gereğince tarafların hak ve yükümlülüklerinin belirlenmesidir.</p>
<h2>Madde 3 – Ürün, fiyat ve ödeme</h2>
<p>Ürünün türü, ölçüsü, adedi, KDV dahil satış bedeli, kargo ücreti ve ödeme şekli sipariş özetinde ve ALICI'ya gönderilen sipariş onay e-postasında belirtildiği gibidir.</p>
<h2>Madde 4 – Teslimat</h2>
<p>Ürün, ödemenin onaylanmasından itibaren yasal 30 günlük süreyi aşmamak kaydıyla, ALICI'nın belirttiği adrese sigortalı olarak teslim edilir. Kişiye özel üretimlerde teslim süresi teklifte belirtilen süredir.</p>
<h2>Madde 5 – Cayma hakkı</h2>
<p>ALICI, ürünün kendisine tesliminden itibaren 14 gün içinde herhangi bir gerekçe göstermeksizin ve cezai şart ödemeksizin sözleşmeden cayma hakkına sahiptir. Cayma bildirimi $mail adresine yazılı olarak yapılır. SATICI, cayma bildiriminin kendisine ulaşmasından itibaren 14 gün içinde toplam bedeli iade eder.</p>
<h2>Madde 6 – Cayma hakkının istisnaları</h2>
<p>ALICI'nın istekleri veya kişisel ihtiyaçları doğrultusunda hazırlanan ürünlerde (özel ölçü, özel renk veya desenle dokunan halılar) cayma hakkı kullanılamaz.</p>
<h2>Madde 7 – Uyuşmazlık</h2>
<p>İşbu sözleşmeden doğan uyuşmazlıklarda Ticaret Bakanlığınca ilan edilen parasal sınırlar dahilinde ALICI'nın yerleşim yerindeki Tüketici Hakem Heyetleri ve Tüketici Mahkemeleri yetkilidir.</p>
<p>ALICI, sipariş onayı ile işbu sözleşmenin tüm koşullarını kabul etmiş sayılır.</p>
HTML],

'on-bilgilendirme' => ['title' => 'Ön Bilgilendirme Formu', 'html' => <<<HTML
<p><b>Satıcı:</b> $co · $addr · $tel · $mail</p>
<p><b>Ürün bilgileri:</b> Siparişe konu ürünün temel nitelikleri (menşe, ölçü, malzeme, düğüm yoğunluğu), KDV dahil fiyatı ve adedi ürün sayfasında ve sipariş özetinde yer almaktadır.</p>
<p><b>Kargo:</b> $free ve üzeri siparişlerde ücretsiz, altında $fee.</p>
<p><b>Ödeme:</b> Kredi/banka kartı (tek çekim veya taksit), havale/EFT veya mağazada ödeme.</p>
<p><b>Teslimat:</b> Stoktaki ürünler 1–3 iş günü içinde kargoya verilir, en geç 30 gün içinde teslim edilir.</p>
<p><b>Cayma hakkı:</b> Teslimden itibaren 14 gün. Kişiye özel üretilen ürünlerde cayma hakkı yoktur.</p>
<p><b>Şikâyet ve itiraz:</b> $mail adresine veya Tüketici Hakem Heyeti / Tüketici Mahkemelerine başvurabilirsiniz.</p>
HTML],

'iade-degisim' => ['title' => 'İade ve Değişim Koşulları', 'html' => <<<HTML
<h2>14 gün koşulsuz iade</h2>
<p>Stoktan satın aldığınız halıyı teslim tarihinden itibaren 14 gün içinde gerekçe göstermeden iade edebilirsiniz.</p>
<h2>İade adımları</h2>
<ol><li>$mail adresine veya WhatsApp hattımıza sipariş numaranızla iade talebinizi iletin.</li><li>Halıyı kullanılmamış, sertifikası ve etiketiyle birlikte rulo halinde paketleyin.</li><li>Anlaşmalı kargomuz halıyı adresinizden ücretsiz teslim alır.</li><li>Halı tarafımıza ulaşıp kontrol edildikten sonra ödemeniz en geç 14 gün içinde aynı ödeme yöntemine iade edilir.</li></ol>
<h2>Değişim</h2>
<p>Farklı bir halıyla değiştirmek isterseniz fiyat farkı tahsil veya iade edilerek değişim yapılır.</p>
<h2>İade kapsamı dışındaki ürünler</h2>
<p>Özel ölçü, renk veya desenle size özel dokunan halılar ve tarafınızca kesilen, yıkanan veya hasar gören ürünler iade edilemez.</p>
HTML],

'kargo-teslimat' => ['title' => 'Kargo ve Teslimat', 'html' => <<<HTML
<ul><li>Halılar rulo halinde, asitsiz kâğıt ve nem bariyerli özel ambalajla paketlenir.</li><li>Tüm gönderiler halının değeri üzerinden sigortalıdır.</li><li>$free ve üzeri siparişlerde kargo ücretsizdir, altında $fee.</li><li>İstanbul içi 1–2 iş günü, diğer iller 2–4 iş günü.</li><li>Büyük ebatlı halılarda (9 m² üzeri) teslimat ekibimiz tarafından serme hizmeti verilir.</li><li>Kargo takip numaranız SMS ve e-posta ile iletilir; <a href="/siparis-takip">Sipariş Takibi</a> sayfasından da görebilirsiniz.</li><li>Teslim alırken paketi kontrol ediniz; hasarlı paketlerde tutanak tutturunuz.</li></ul>
<h2>Yurt dışı gönderim</h2>
<p>Yurt dışı gönderimler için lütfen bizimle iletişime geçin; gümrük ve kargo maliyetini içeren teklif hazırlayalım.</p>
HTML],
];
