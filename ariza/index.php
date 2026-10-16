<?php include 'baglan.php'; ?>
<!DOCTYPE html>
<html lang="tr">   
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>IT Arıza Bildirimi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light"> 

    <nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm mb-4">  
        <div class="container">
            <span class="navbar-brand mb-0 h1">IT Arıza Sistemi</span>
            <div class="navbar-nav">
                //linkler
                <a class="nav-link active fw-bold" href="index.php">Arıza Bildir</a>
                <a class="nav-link" href="durum_izle.php">Durum Takibi</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm mx-auto" style="max-width: 500px;">      
            <div class="card-body">
                <h3 class="card-title text-center mb-4">Arıza Kaydı</h3>
                
                <?php
                if ($_POST) {
                    $isim = $_POST['personel_isim']; 
                    $departman = $_POST['departman']; 
                    $cihaz = $_POST['cihaz_adi'];
                    $ariza = $_POST['ariza_detay'];
$oncelik = $_POST['oncelik'];
                    $ekle = $db->prepare("INSERT INTO arizalar (personel, departman, cihaz_adi, ariza_detay,oncelik, durum) VALUES (?, ?, ?, ?, ?, ?)");
                    $sonuc = $ekle->execute([$isim, $departman, $cihaz, $ariza, $oncelik, 'Beklemede']);
                    // <!-- kayıt sonucu ve durum takibine yönlendirme -->
                    if ($sonuc) {   
                        echo " 
                        <script>
                            Swal.fire({
                                title: 'Başarılı!',
                                text: 'Arıza Kaydınız Bilgi İşlem Birimine İletilmiştir',
                                icon: 'success',
                                timer: 3000,
                                showConfirmButton: false
                            }).then(function() {
                                window.location.href = 'durum_izle.php';  
                            });
                        </script>";
                        exit;
                    } else {
                        echo '<div class="alert alert-danger">Veritabanına kayıt sırasında bir hata oluştu!</div>';
                    }
                }
                ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Adınız Soyadınız:</label>
                        <input type="text" name="personel_isim" class="form-control" placeholder="Örn: Ahmet Yılmaz" >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Departman:</label>
                        <select name="departman" class="form-select" required>
                        
                            <option value="" selected disabled>Seçiniz...</option>
                             <option value="Genel">Genel</option>
                            <option value="Üretim">Üretim</option>
                            <option value="Muhasebe-Finans">Muhasebe/Finans</option>
                            <option value="Sevkiyat">Sevkiyat</option>
                            <option value="Kalite Kontrol">Kalite Kontrol</option>
                            <option value="Grafik Tasarım">Grafik Tasarım</option>
                            <option value="İnsan Kaynakları">İnsan Kaynakları</option>
                            <option value="Planlama">Planlama</option>
                            <option value="Satış-Pazarlama">Satış/Pazarlama</option>
                            
                            <option value="Yönetim">Yönetim</option>
                        </select>
                    </div>
                

                    <div class="mb-3">
                        <label class="form-label fw-bold">Arızalı Cihaz:</label>
                        <input type="text" name="cihaz_adi" class="form-control" 
                               value="<?php echo isset($_GET['cihaz']) ? htmlspecialchars($_GET['cihaz']) : ''; ?>" placeholder="Örn: Yazıcı" required>
                    </div>

                    <div class="mb-3">
    <label class="form-label">Öncelik Durumu</label>
    <select name="oncelik" class="form-select">
        <option value="Normal">Normal</option>
        <option value="Acil"> Acil (Hemen Müdahale Gerekli)</option>
    </select>
</div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Arıza Nedir?</label>
                        <textarea name="ariza_detay" class="form-control" rows="3" placeholder="Sorunu açıklayın..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-2 fw-bold">Kaydı Gönder</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>