<?php
session_start();
if (!isset($_SESSION['admin_yetki']) || $_SESSION['admin_yetki'] !== true) {
    header("Location: admin_login.php");
    exit;
}
include 'baglan.php';


if (isset($_GET['islem']) && $_GET['islem'] == 'tamamla' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $not = $_POST['cozum_notu'];
    
    $sorgu = $db->prepare("UPDATE arizalar SET durum = 'Arıza Giderildi', cozum_notu = ? WHERE id = ?");
    $sonuc = $sorgu->execute([$not, $id]);
    
    if($sonuc) {
        header("Location: admin.php?durum=ok");
        exit;
    }
}

// 2. İŞLEMLER: SİLME
if (isset($_GET['islem']) && $_GET['islem'] == 'sil' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $sorgu = $db->prepare("DELETE FROM arizalar WHERE id = ?");
    $sorgu->execute([$id]);
    header("Location: admin.php?durum=silindi");
    exit;
}


$toplam = $db->query("SELECT count(*) FROM arizalar")->fetchColumn();
$bekleyen = $db->query("SELECT count(*) FROM arizalar WHERE durum = 'Beklemede'")->fetchColumn();
$tamamlanan = $db->query("SELECT count(*) FROM arizalar WHERE durum = 'Arıza Giderildi'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Yönetim Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        @keyframes yanipSon { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.7; transform: scale(1.05); } 100% { opacity: 1; transform: scale(1); } }
        .acil-animasyon { animation: yanipSon 1s infinite; display: inline-block; padding: 4px 10px !important; border-radius: 20px !important; font-weight: 600; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .stats-card { border: none; border-radius: 15px; transition: transform 0.3s ease; background: #fff; }
        .stats-card:hover { transform: translateY(-5px); }
        .icon-box { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .bg-soft-primary { background-color: #eef2ff; color: #4f46e5; }
        .bg-soft-warning { background-color: #fff4e5; color: #ff9800; }
        .bg-soft-success { background-color: #e8f5e9; color: #4caf50; }
        .stat-value { font-size: 1.8rem; font-weight: 700; margin-bottom: 0; }
        .stat-label { font-size: 0.85rem; color: #6c757d; font-weight: 600; text-transform: uppercase; }
        .table-container { border-radius: 15px; overflow: hidden; border: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1"><i class="bi bi-cpu-fill me-2"></i>IT Yönetici Paneli</span>
            <div class="d-flex">
                <a href="durum_izle.php" target="_blank" class="btn btn-outline-info btn-sm me-2">Takip Panosu</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Çıkış</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stats-card shadow-sm border-start border-primary border-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-soft-primary me-3"><i class="bi bi-list-task"></i></div>
                            <div><p class="stat-label mb-1">Toplam</p><h3 class="stat-value"><?php echo $toplam; ?></h3></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card shadow-sm border-start border-warning border-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-soft-warning me-3"><i class="bi bi-clock-history"></i></div>
                            <div><p class="stat-label mb-1">Bekleyenler</p><h3 class="stat-value text-warning"><?php echo $bekleyen; ?></h3></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <a href="arsiv.php" class="text-decoration-none">
                    <div class="card stats-card shadow-sm border-start border-success border-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-soft-success me-3"><i class="bi bi-check-circle"></i></div>
                                <div><p class="stat-label mb-1 text-dark">Giderilenler</p><h3 class="stat-value text-success"><?php echo $tamamlanan; ?></h3></div>

                    
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="card table-container shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-secondary">Aktif Arıza Kuyruğu</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-muted small">
                                <th class="ps-4">Personel / Departman</th>
                                <th>Cihaz</th>
                                <th>Arıza Detayı</th>
                                <th>Durum</th>
                                <th class="text-end pe-4">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                           
                            $sorgu = $db->query("SELECT * FROM arizalar WHERE durum = 'Beklemede' ORDER BY (CASE WHEN oncelik = 'Acil' THEN 1 ELSE 2 END), id DESC");
                            while ($satir = $sorgu->fetch(PDO::FETCH_ASSOC)) {
                                $kayit_zamani = new DateTime($satir['tarih']);
                                $fark = $kayit_zamani->diff(new DateTime());
                                $sure_metni = ($fark->h > 0 ? $fark->h . " sa " : "") . $fark->i . " dk";
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo htmlspecialchars($satir['personel']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($satir['departman'] ?? 'Genel'); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($satir['cihaz_adi']); ?></td>
                                <td><?php echo htmlspecialchars($satir['ariza_detay']); ?>  </td>
                               <td>
    <?php 
    // Tarih Hesaplama
    $kayit_zamani = new DateTime($satir['tarih']);
    $simdi = new DateTime();
    $bugun_mu = $kayit_zamani->format('Y-m-d') == $simdi->format('Y-m-d');
    
    // Bugünse sadece saat, değilse Gün/Ay Saat
    $gorunur_zaman = $bugun_mu ? $kayit_zamani->format('H:i') : $kayit_zamani->format('d/m H:i');
    ?>
    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">
        <i class="bi bi-hourglass-split me-1"></i>Beklemede
    </span>
    <div class="mt-1" style="font-size: 0.75rem; color: #6c757d;">
        <i class="bi bi-clock"></i> <?php echo $gorunur_zaman; ?> <br>
        <i class="bi bi-stopwatch"></i> <?php echo $sure_metni; ?>dir bekliyor
    </div>
</td>

                                <td class="text-end pe-4">
                                    <?php if ($satir['oncelik'] == 'Acil'): ?>
                                        <span class="badge bg-danger acil-animasyon me-2">🚨 ACİL</span>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="btn btn-sm btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#notEkleModal<?php echo $satir['id']; ?>">
                                        <i class="bi bi-check2-square"></i> Çözümle
                                    </button>

                                    <a href="admin.php?islem=sil&id=<?php echo $satir['id']; ?>" class="btn btn-sm btn-outline-danger shadow-sm ms-1" onclick="return confirm('Silinsin mi?')">
                                        <i class="bi bi-trash"></i>
                                    </a>

                                    <div class="modal fade" id="notEkleModal<?php echo $satir['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered text-start">
                                            <div class="modal-content shadow">
                                                <form action="admin.php?islem=tamamla" method="POST">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title fw-bold">Çözüm Notu: <?php echo $satir['cihaz_adi']; ?></h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" value="<?php echo $satir['id']; ?>">
                                                        <label class="form-label small fw-bold text-muted">YAPILAN İŞLEM</label>
                                                        <textarea name="cozum_notu" class="form-control bg-light border-0" rows="4"  placeholder="Kablo değişti, testler yapıldı..."></textarea>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="submit" class="btn btn-success w-100 py-2">Kaydet ve Arşivle</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>