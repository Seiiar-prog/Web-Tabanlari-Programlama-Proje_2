<?php
require_once 'config.php';
require_once 'auth.php';
checkAuth();

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Подгружаем данные проекта и ставку фрилансера
$stmt = $pdo->prepare("SELECT p.*, u.username, u.email, u.hourly_rate FROM projects p JOIN users u ON p.user_id = u.id WHERE p.id = ? AND p.user_id = ?");
$stmt->execute([$id, $user_id]);
$data = $stmt->fetch();

if (!$data) { die("Fatura bilgisi yüklenemedi."); }

$total_amount = $data['logged_hours'] * $data['hourly_rate'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Fatura - <?=htmlspecialchars($data['project_name'])?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; color: #000; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); }
        @media print {
            .no-print { display: none; }
            .invoice-box { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>

<div class="container my-4 no-print text-center">
    <button onclick="window.print()" class="btn btn-success px-4">🖨️ Faturayı Yazdır / PDF Olarak Kaydet</button>
    <a href="index.php" class="btn btn-secondary px-4">Panoya Dön</a>
</div>

<div class="invoice-box mt-5">
    <div class="row mb-4">
        <div class="col-6">
            <h3><strong>FATURA (INVOICE)</strong></h3>
            <p class="text-muted">Fatura No: #INV-<?=$data['id']?><br>Tarih: <?=date('d.m.Y')?></p>
        </div>
        <div class="col-6 text-end">
            <h5><strong>Yüklenici (Freelancer):</strong></h5>
            <p><?=htmlspecialchars($data['username'])?><br><?=htmlspecialchars($data['email'])?></p>
        </div>
    </div>
    <hr>
    <div class="row mb-4">
        <div class="col-12">
            <h5><strong>Müşteri Bilgileri:</strong></h5>
            <p><?=htmlspecialchars($data['client_name'])?></p>
        </div>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Açıklama / Proje</th>
                <th class="text-center">Harcanan Süre</th>
                <th class="text-end">Saatlik Oran</th>
                <th class="text-end">Toplam Tutar</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?=htmlspecialchars($data['project_name'])?> (Sistem Geliştirme Hizmeti)</td>
                <td class="text-center"><?=$data['logged_hours']?> Saat</td>
                <td class="text-end"><?=number_format($data['hourly_rate'], 2)?> TL</td>
                <td class="text-end"><?=number_format($total_amount, 2)?> TL</td>
            </tr>
            <tr class="fw-bold">
                <td colspan="3" class="text-end">Genel Toplam:</td>
                <td class="text-end text-success"><?=number_format($total_amount, 2)?> TL</td>
            </tr>
        </tbody>
    </table>

    <div class="mt-5 pt-3 border-top text-center text-muted small">
        Bu fatura Freelancer CRM sistemi tarafından otomatik olarak üretilmiştir. Ödeme 14 iş günü içinde yapılmalıdır.
    </div>
</div>

</body>
</html>