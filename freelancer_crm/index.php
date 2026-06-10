<?php
require_once 'config.php';
require_once 'auth.php';
checkAuth();

$user_id = $_SESSION['user_id'];

// Обновление текущей ставки сессии из БД (на случай изменений)
$stmtUser = $pdo->prepare("SELECT hourly_rate FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$uData = $stmtUser->fetch();
$hourly_rate = $uData['hourly_rate'];

// CREATE: Добавление нового проекта
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_project'])) {
    $client_name = trim($_POST['client_name']);
    $project_name = trim($_POST['project_name']);
    $stage = $_POST['stage'];

    if (!empty($client_name) && !empty($project_name)) {
        $stmt = $pdo->prepare("INSERT INTO projects (user_id, client_name, project_name, stage) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $client_name, $project_name, $stage]);
        header("Location: index.php");
        exit;
    }
}

// DELETE: Удаление проекта
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['delete_id'], $user_id]);
    header("Location: index.php");
    exit;
}

// READ: Выгрузка всех проектов пользователя
$stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$all_projects = $stmt->fetchAll();

// Распределяем проекты по колонкам для Канбан-доски
$stages = ['Planlama' => [], 'Tasarım' => [], 'Geliştirme' => [], 'Test' => [], 'Tamamlandı' => []];
foreach ($all_projects as $p) {
    if (array_key_exists($p['stage'], $stages)) {
        $stages[$p['stage']][] = $p;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Freelancer CRM - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .kanban-col { background: #f8f9fa; border-radius: 8px; padding: 15px; min-height: 400px; }
        .project-card { border-left: 5px solid #0d6efd; transition: transform 0.2s; }
        .project-card:hover { transform: translateY(-3px); }
        .stage-Tamamlandı { border-left-color: #198754; }
        .stage-Test { border-left-color: #ffc107; }
        .stage-Geliştirme { border-left-color: #0dcaf0; }
        .stage-Tasarım { border-left-color: #6f42c1; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand" href="index.php">💼 Freelancer CRM</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text text-white me-3">Hoş geldiniz, <strong><?=htmlspecialchars($_SESSION['username'])?></strong> (Saatlik: <?=$hourly_rate?> TL)</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Çıkış Yap</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Proje ve İş Takip Panosu</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProjectModal">+ Yeni Proje Ekle</button>
    </div>

    <div class="row g-3">
        <?php foreach($stages as $stage_name => $projects): ?>
            <div class="col-md">
                <div class="kanban-col shadow-sm border">
                    <h5 class="border-bottom pb-2 mb-3 text-secondary d-flex justify-content-between align-items-center">
                        <?=$stage_name?>
                        <span class="badge bg-secondary rounded-pill"><?=count($projects)?></span>
                    </h5>
                    
                    <?php foreach($projects as $project): 
                        $cost = $project['logged_hours'] * $hourly_rate;
                    ?>
                        <div class="card mb-3 shadow-sm project-card stage-<?=$stage_name?>">
                            <div class="card-body p-3">
                                <h6 class="card-title mb-1 text-dark"><?=htmlspecialchars($project['project_name'])?></h6>
                                <p class="card-text text-muted small mb-2">Müşteri: <?=htmlspecialchars($project['client_name'])?></p>
                                <div class="bg-light p-2 rounded mb-2 small border">
                                    <strong>Süre:</strong> <?=$project['logged_hours']?> Saat <br>
                                    <strong>Maliyet:</strong> <?=number_format($cost, 2)?> TL
                                </div>
                                <div class="d-flex justify-content-between">
                                    <a href="edit.php?id=<?=$project['id']?>" class="btn btn-sm btn-outline-warning py-0 px-2">Düzenle / Süre Ekle</a>
                                    <?php if($stage_name === 'Tamamlandı'): ?>
                                        <a href="invoice.php?id=<?=$project['id']?>" target="_blank" class="btn btn-sm btn-outline-success py-0 px-2">Fatura (PDF)</a>
                                    <?php endif; ?>
                                    <a href="index.php?delete_id=<?=$project['id']?>" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="return confirm('Emin misiniz?');">Sil</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="addProjectModal" $id="addProjectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Yeni Proje Detayları</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
            <input type="hidden" name="create_project" value="1">
            <div class="mb-3">
                <label class="form-label">Müşteri Adı / Firma</label>
                <input type="text" name="client_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Proje Tanımı / Başlık</label>
                <input type="text" name="project_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Başlangıç Aşaması</label>
                <select name="stage" class="form-select">
                    <option value="Planlama">Planlama</option>
                    <option value="Tasarım">Tasarım</option>
                    <option value="Geliştirme">Geliştirme</option>
                    <option value="Test">Test</option>
                </select>
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
        <button type="submit" class="btn btn-primary">Projeyi Başlat</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>