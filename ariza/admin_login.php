<?php
session_start();
if (isset($_POST['sifre'])) {
    if ($_POST['sifre'] == 'admin123') {
        $_SESSION['admin_yetki'] = true;
        header("Location: admin.php");
        exit;
    } else { $hata = "Hatalı şifre!"; }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>IT Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; height: 100vh; display: flex; align-items: center; }
        .login-box { width: 380px; margin: auto; padding: 30px; background: #fff; border-top: 5px solid #212529; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-dark { border-radius: 20px; padding: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h4 class="text-center mb-4 text-dark fw-bold">YÖNETİCİ GİRİŞİ</h4>
        <?php if(isset($hata)) echo "<div class='alert alert-danger py-2 small'>$hata</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Yönetici Şifresi</label>
                <input type="password" name="sifre" class="form-control" placeholder="••••••" required autofocus>
            </div>
            <button type="submit" class="btn btn-dark w-100">Giriş Yap</button>
        </form>
    </div>
</body>
</html>