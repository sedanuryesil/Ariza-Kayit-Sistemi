İşte orijinal README yapınızı ve dilinizi birebir koruyarak, yalnızca istediğiniz 3 detay ile tasarım simgelerini eklediğim güncel metin:

---

# Arıza Kayıt Sistemi

Bu proje, Vetaş Plastik fabrikasındaki bilgi işlem biriminin arıza bildirimi ve takip süreçlerini dijitalleştirmek amacıyla geliştirilmiş bir dağıtımdır.

## 🛠️ Özellikler

* **QR Kod Entegrasyonu:** Firma içerisinde cihazlar veya belirli koridorların üzerine yerleştirilen QR kodlar, yerel Wi-Fi ağı üzerinden doğrudan arıza raporu ekranına yönlendirilir.
* **Kullanıcı Paneli:**
* **Arıza Bildirimi:** Personel bilgileri, departman, arızalı cihaz, parlaklık durumu (Normal/Acil) ve arıza detayı girilerek kayıt oluşturulur.
* **Durum Takibi:** Kullanıcılar, bildirdikleri arızaların beklemede veya çözüldüğünü canlı güncellemeler sayesinde sayfa yenilemeden takip edebilirler.


* **Yönetim Paneli:**
* **Öncelikli Arıza Kuyruğu:** Acil olarak işaretlenen arızalar, BT ekibinin gözünden kaçmaması için listenin en üstüne taşınır.
* **Çözümleme ve Arşivleme:** BT personeli arızayı çözerken çözüm notu sunabilir. Tamamlanan kayıtlar, geçmişteki benzer bilgilerin hızlı çözülebilmesi için arşive aktarılır (Arıza Arşivlemesi).
* **İstatistiksel Grafik ve Dashboard Paneli:** En sık arıza yapan durumların görsel analizi ve enlere göre görselleştirme sağlayan grafiksel dashboard paneli sunulur.
* **Arama ve Filtreleme:** Arşiv ve aktif kuyruk üzerinde personel, cihaz veya departman bazlı hızlı arama yapılabilir.
* **Güvenli Erişim ve Arıza Yönetimi (CRUD):** Yönetici paneli yetkisiz erişimlerin engellenmesi için yönetici girişini gerektirir; tüm arıza yönetim CRUD işlemleri bu panel üzerinden gerçekleştirilir.



## 💻 Kullanılan Teknolojiler

* **Arka Uç:** PHP
* **Veritabanı:** MySQL, phpMyAdmin, XAMPP
* **Ön Uç:** HTML, CSS, JavaScript
