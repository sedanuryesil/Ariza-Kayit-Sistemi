<?php 
include 'baglan.php'; 
$sorgu = $db->query("SELECT * FROM arizalar ORDER BY id DESC");
?>

<!DOCTYPE html>  
<!-- //bootstrap kütüphanesi için eklediğim html5 uyumluluğu kalmalı kaldırayım deme!! -->
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arıza Durum Takibi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- 30 saniyede bir güncelliyoruz yani canlı takip -->
    <meta http-equiv="refresh" content="30"> 
<!-- tasarım -->
    <style>   
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }  //yazı tipi 
        .table-card { border: none; border-radius: 12px; overflow: hidden; }  //yuvarlak köşe 
        .badge-pill { border-radius: 50px; padding: 6px 12px; font-weight: 500; font-size: 0.85rem; }
        .device-name { color: #212529; font-weight: 600; }
        .time-text { color: #6c757d; font-size: 0.8rem; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1"><i class="bi bi-activity me-2"></i>IT Takip</span>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Arıza Bildir</a>
                <a class="nav-link active fw-bold border-bottom" href="durum_izle.php">Durum Takibi</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-secondary fw-light">Güncel Arıza Listesi</h4>
                    <span class="badge bg-light text-dark border"><i class="bi bi-clock-history me-1"></i> Canlı Güncelleniyor</span>
                </div>

                <div class="card table-card shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="text-secondary">
                                    <th class="ps-4">Cihaz/Personel</th>
                                    <th>Arıza Detayı</th>
                                    <th>Tarih</th>
                                    <th class="text-center">Durum</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($satir = $sorgu->fetch(PDO::FETCH_ASSOC)) {
                                    $mevcut_durum = $satir['durum']; 
                                    $is_done = ($mevcut_durum == 'Arıza Giderildi');

                                    // Renk ve İkon Belirleme
                                    $badge_class = $is_done ? 'bg-success text-white' : 'bg-warning text-dark';
                                    $icon = $is_done ? 'bi-check2-circle' : 'bi-hourglass-split';
                                ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="device-name"><?php echo htmlspecialchars($satir['cihaz_adi']); ?></div>
                                            <div class="small text-muted"><?php echo htmlspecialchars($satir['personel']); ?></div>
                                        </td>
                                        <td class="text-secondary"><?php echo htmlspecialchars($satir['ariza_detay']); ?> </td>
                                        <td>
    <?php 
    // Tarih Hesaplama
    $kayit_zamani = new DateTime($satir['tarih']);
    $simdi = new DateTime();
    $bugun_mu = $kayit_zamani->format('Y-m-d') == $simdi->format('Y-m-d');
    
    // Bugünse sadece saat, değilse Gün/Ay Saat
    $gorunur_zaman = $bugun_mu ? $kayit_zamani->format('H:i') : $kayit_zamani->format('d/m H:i');
    ?>
    
    <div class="mt-1" style="font-size: 0.75rem; color: #6c757d;">
        <i class="bi bi-clock"></i> <?php echo $gorunur_zaman; ?> <br>
        
    </div>
</td>
                                        <td class="text-center">
                                            <span class="badge badge-pill <?php echo $badge_class; ?>">
                                                <i class="bi <?php echo $icon; ?> me-1"></i>
                                                <?php echo htmlspecialchars($mevcut_durum); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>