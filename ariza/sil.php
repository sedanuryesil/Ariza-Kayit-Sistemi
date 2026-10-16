<?php
include 'baglan.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sil = $db->prepare("DELETE FROM arizalar WHERE id = ?"); // güvenli silme işlemi (arşiv için geçerli değil)
    $sonuc = $sil->execute([$id]); 

    if ($sonuc) {
        header("Location: admin.php"); //silme işleminden sonra yönetim paneline geçiş
    } else {
        echo "Silme işlemi sırasında bir hata oluştu.";
    }
}
?>