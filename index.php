<?php
require_once 'includes/functions.php';

$pageTitle = 'Dashboard - Google Forms Clone';
$forms = readForms();
?>

<?php include 'includes/header.php'; ?>

<nav class="navbar navbar-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">
            <i class="bi bi-file-earmark-text"></i> Google Forms Clone
        </span>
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
