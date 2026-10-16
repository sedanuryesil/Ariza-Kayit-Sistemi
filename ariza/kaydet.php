<?php
include 'baglan.php'; 

if ($_POST) { //admin php sayfasındaki aktif arıza kuyruğu tablosu
    $cihaz = $_POST['cihaz_adi'];
    $detay = $_POST['ariza_detay'];
    $kisi  = $_POST['bildiren_kisi'];

    
    $sorgu = $db->prepare("INSERT INTO arizalar SET cihaz_adi = ?, ariza_detay = ?, bildiren_kisi = ?");
    $ekle = $sorgu->execute([$cihaz, $detay, $kisi]);

    if ($ekle) {
        echo "Kayıt başarıyla oluşturuldu! Teknik ekibe iletildi.";
        header("Refresh: 2; url=index.php"); //Bildirim mesajı süresi 
    } else {
        echo "Bir hata oluştu.";
    }
}
?>