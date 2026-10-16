
<?php include 'baglan.php'; ?>
<?php 
include 'baglan.php'; 


$grafikSorgu = $db->query("SELECT cihaz_adi, COUNT(*) as adet FROM arizalar WHERE durum = 'Arıza Giderildi' GROUP BY cihaz_adi ORDER BY adet DESC LIMIT 5");
$cihazlar = [];
$adetler = [];

while($row = $grafikSorgu->fetch(PDO::FETCH_ASSOC)) {
    $cihazlar[] = $row['cihaz_adi'];
    $adetler[] = $row['adet'];
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Arıza Arşivi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; }
        .table thead { background-color: #f1f5f9; }
    </style>
</head>
<body>
    <div class="container py-5">
    <div class="container-fluid px-4 mt-4">
    <div class="row align-items-center mb-4 pb-2 border-bottom">
        <!-- 1. Başlık Kısmı -->

<div class="row align-items-center mb-4 pb-2 border-bottom">
    
    <!-- 1. Başlık Kısmı -->
    <div class="col-md-3">
        <h4 class="fw-bold text-dark m-0">Arıza Arşivi</h4>
    </div>

    <!-- 2. Orta Kısım: Arama Kutusu -->
    <div class="col-md-6">
        <form action="arsiv.php" method="GET">
            <div class="input-group" style="max-width: 500px; margin: 0 auto;">
                <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 8px 0 0 8px;">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="ara" class="form-control border-start-0 ps-0" 
                       placeholder="Personel veya cihaz adı ile ara..." 
                       value="<?php echo isset($_GET['ara']) ? htmlspecialchars($_GET['ara']) : ''; ?>"
                       style="border-radius: 0 8px 8px 0; height: 42px; box-shadow: none; border-color: #ced4da;">
                
                <button class="btn btn-dark ms-2 px-4" type="submit" style="border-radius: 8px; font-weight: 500;">
                    Ara
                </button>

                <?php if(isset($_GET['ara']) && $_GET['ara'] != ''): ?>
                    <a href="arsiv.php" class="btn btn-link text-decoration-none text-secondary align-self-center">
                        <i class="bi bi-x-circle"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

   
    <div class="col-md-3 d-flex justify-content-end gap-2">
        <button class="btn btn-outline-dark shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#grafikAlani" style="border-radius: 8px; border: 1px solid #333;">
            <i class="bi bi-bar-chart-line me-1"></i> Grafik
        </button>

        <a href="admin.php" class="btn btn-outline-dark shadow-sm" style="border-radius: 8px; border: 1px solid #333;">
            <i class="bi bi-arrow-left me-1"></i> Panele Dön
        </a>
    </div>
</div>
        
        <div class="collapse mt-3" id="grafikAlani">
            <div class="card card-body shadow-sm border-0" style="border-radius: 15px;">
                <h5 class="card-title fw-bold text-dark"><i class="bi bi-graph-up-arrow me-2"></i>En Sık Arıza Yapan Cihazlar</h5>
                <hr>
                <canvas id="arizaGrafigi" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>
    </div>
</div>
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Personel / Bölüm</th>
                            <th>Cihaz</th>
                            <th>Arıza Detayı</th>
                            <th>Çözüm Notu</th> <th>Tarih</th>
                            <th class="pe-4">Durum</th>
                        </tr>
                </div>
                    </thead>
        <tbody>
<?php

$search = isset($_GET['ara']) ? trim($_GET['ara']) : '';


if (!empty($search)) {
    $sorgu = $db->prepare("SELECT * FROM arizalar WHERE durum = 'Arıza Giderildi' AND (personel LIKE ? OR cihaz_adi LIKE ? OR ariza_detay LIKE ? OR departman LIKE ?) ORDER BY tarih DESC");
    $sorgu->execute(["%$search%", "%$search%", "%$search%", "%$search%"]);
} else {
    $sorgu = $db->query("SELECT * FROM arizalar WHERE durum = 'Arıza Giderildi' ORDER BY tarih DESC");
}


while($satir = $sorgu->fetch(PDO::FETCH_ASSOC)):
?>
    <tr>
        <td class="ps-4">
            <div class="fw-bold"><?php echo htmlspecialchars($satir['personel']); ?></div>
            <div class="small text-muted"><?php echo htmlspecialchars($satir['departman']); ?></div>
        
        </td>
        <td><?php echo htmlspecialchars($satir['cihaz_adi']); ?></td>
        <td><small><?php echo htmlspecialchars($satir['ariza_detay']); ?></small></td>
        <td class="text-success italic">
            <?php echo htmlspecialchars($satir['cozum_notu']); ?>
        </td>
        <td><small><?php echo date('d.m.Y H:i', strtotime($satir['tarih'])); ?></small></td>
        <td class="pe-4">
            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Giderildi</span>
        </td>
    </tr>
<?php endwhile; ?>

<?php if($sorgu->rowCount() == 0): ?>
    <tr>
        <td colspan="6" class="text-center py-4 text-muted">Aranan kriterlere uygun kayıt bulunamadı.</td>
    </tr>
<?php endif; ?>
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const ctx = document.getElementById('arizaGrafigi');

new Chart(ctx, {
    type: 'bar', // Sütun grafiği
    data: {
        labels: <?php echo json_encode($cihazlar); ?>,
        datasets: [{
            label: 'Arıza Sayısı',
            data: <?php echo json_encode($adetler); ?>,
            backgroundColor: 'rgba(135, 150, 53, 0.2)',
            borderColor: 'rgba(92, 83, 83, 0.37)',
            borderWidth: 1
        }]
    },
    options: {
    responsive: true,
    plugins: {
        legend: {
            display: true,
            position: 'bottom', 
            labels: {
                boxWidth: 12,    
                font: {
                    size: 12     
                }
            }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: { stepSize: 1 }
        }
    }
}
});
</script>
</body>
</html>