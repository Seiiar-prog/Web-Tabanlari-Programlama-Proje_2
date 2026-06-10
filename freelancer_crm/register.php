<?php
require_once 'config.php';
require_once 'auth.php';

if (isLoggedIn()) { header("Location: index.php"); exit; }

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $hourly_rate = floatval($_POST['hourly_rate']);

    if (!empty($username) && !empty($email) && !empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, hourly_rate) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword, $hourly_rate]);
            $success = "Kayıt başarılı! Şimdi giriş yapabilirsiniz.";
        } catch (PDOException $e) {
            $error = "Kullanıcı adı veya E-posta zaten mevcut.";
        }
    } else { $error = "Lütfen gerekli alanları doldurun."; }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Freelancer CRM - Kayıt Ol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0">Freelancer CRM Kayıt</h4>
                </div>
                <div class="card-body p-4">
                    <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
                    <?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kullanıcı Adı</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">E-posta</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Şifre</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Saatlik Çalışma Ücreti (TL)</label>
                            <input type="number" step="0.01" name="hourly_rate" class="form-control" value="500.00" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Hesap Oluştur</button>
                    </form>
                    <hr><p class="text-center mb-0">Zaten üye misiniz? <a href="login.php" class="text-decoration-none">Giriş Yap</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>