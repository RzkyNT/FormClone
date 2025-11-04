<?php
require_once 'includes/functions.php';

$pageTitle = 'Dashboard - FormBuilder';
$forms = readForms();
?>

<?php include 'includes/header.php'; ?>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
    <div class="container-fluid px-4">
        <a href="index.php" class="navbar-brand fw-bold">
            <i class="bi bi-file-earmark-text-fill"></i> FormBuilder
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="bi bi-grid"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-light btn-sm ms-3" href="create_form.php">
                        <i class="bi bi-plus-circle"></i> Buat Formulir
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Formulir Saya</h2>
        <a href="create_form.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Buat Formulir Baru
        </a>
    </div>

    <?php if (empty($forms)): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
            <h4 class="mt-3 text-muted">Belum ada formulir</h4>
            <p class="text-muted">Mulai dengan membuat formulir pertama Anda</p>
            <a href="create_form.php" class="btn btn-primary mt-3">
                <i class="bi bi-plus-circle"></i> Buat Formulir Baru
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($forms as $form): ?>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="form-list-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h5 class="mb-2"><?php echo sanitize($form['title']); ?></h5>
                                <p class="text-muted small mb-2">
                                    <?php echo sanitize($form['description'] ?? ''); ?>
                                </p>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-calendar"></i> 
                                    <?php echo date('d M Y', strtotime($form['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-3 d-flex gap-2">
                            <a href="view_form.php?id=<?php echo sanitize($form['id']); ?>" 
                               class="btn btn-sm btn-outline-primary flex-grow-1" target="_blank">
                                <i class="bi bi-eye"></i> Lihat
                            </a>
                            <a href="responses.php?id=<?php echo sanitize($form['id']); ?>" 
                               class="btn btn-sm btn-outline-success flex-grow-1">
                                <i class="bi bi-bar-chart"></i> Respons
                            </a>
                            <a href="create_form.php?id=<?php echo sanitize($form['id']); ?>" 
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button onclick="deleteForm('<?php echo sanitize($form['id']); ?>')" 
                                    class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteForm(formId) {
    if (confirm('Apakah Anda yakin ingin menghapus formulir ini?')) {
        fetch('api/delete_form.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: formId})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Formulir berhasil dihapus', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('Gagal menghapus formulir', 'danger');
            }
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>
