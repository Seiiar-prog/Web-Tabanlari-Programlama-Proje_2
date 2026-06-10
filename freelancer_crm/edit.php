<?php
require_once 'config.php';
require_once 'auth.php';
checkAuth();

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$project = $stmt->fetch();

if (!$project) { die("Proje bulunamadı veya yetkiniz yok."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_project'])) {
    $client_name = trim($_POST['client_name']);
    $project_name = trim($_POST['project_name']);
    $stage = $_POST['stage'];
    $logged_hours = floatval($_POST['logged_hours']);

    if (!empty($client_name) && !empty($project_name)) {
        $stmt = $pdo->prepare("UPDATE projects SET client_name = ?, project_name = ?, stage = ?, logged_hours = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$client_name, $project_name, $stage, $logged_hours, $id, $user_id]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Proje Düzenle - Freelancer CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-warning py-3">
                    <h5 class="mb-0 text-dark">Proje Güncelleme & Zaman Takibi</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="update_project" value="1">
                        <div class="mb-3">
                            <label class="form-label">Müşteri Adı</label>
                            <input type="text" name="client_name" class="form-control" value="<?=htmlspecialchars($project['client_name'])?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Proje Adı</label>
                            <input type="text" name="project_name" class="form-control" value="<?=htmlspecialchars($project['project_name'])?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Proje Aşaması (Kanban Kolonu)</label>
                            <select name="stage" class="form-select">
                                <option value="Planlama" <?=$project['stage'] === 'Planlama' ? 'selected' : ''?>>Planlama</option>
                                <option value="Tasarım" <?=$project['stage'] === 'Tasarım' ? 'selected' : ''?>>Tasarım</option>
                                <option value="Geliştirme" <?=$project['stage'] === 'Geliştirme' ? 'selected' : ''?>>Geliştirme</option>
                                <option value="Test" <?=$project['stage'] === 'Test' ? 'selected' : ''?>>Test</option>
                                <option value="Tamamlandı" <?=$project['stage'] === 'Tamamlandı' ? 'selected' : ''?>>Tamamlandı</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Toplam Harcanan Süre (Saat)</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="logged_hours" id="hoursInput" class="form-control" value="<?=$project['logged_hours']?>">
                                <button type="button" class="btn btn-outline-secondary" onclick="addTime(1)">+1 Saat Ekle</button>
                                <button type="button" class="btn btn-outline-secondary" onclick="addTime(0.5)">+30 Dk Ekle</button>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-warning flex-grow-1">Değişiklikleri Kaydet</button>
                            <a href="index.php" class="btn btn-secondary">İptal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function addTime(val) {
    let input = document.getElementById('hoursInput');
    input.value = (parseFloat(input.value) + val).toFixed(1);
}
</script>
</body>
</html>