<?php
include 'baglan.php';

if (isset($_GET['id']) && isset($_GET['durum'])) {
    $id = $_GET['id'];
    $yeni_durum = $_GET['durum']; //arızanın güncel durumunun bilgisi

    $guncelle = $db->prepare("UPDATE arizalar SET durum = ? WHERE id = ?");
    $sonuc = $guncelle->execute([$yeni_durum, $id]);

    if ($sonuc) {
        header("Location: admin.php"); // işlem bitince panele geri döner
    } else {
        echo "Güncelleme sırasında hata oluştu.";
    }
}
?>