<?php
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$form = getFormById($_GET['id']);
if (!$form) {
    header('Location: index.php');
    exit;
}

$responses = getResponsesByFormId($_GET['id']);
$pageTitle = 'Respons - ' . sanitize($form['title']);
?>

<?php include 'includes/header.php'; ?>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
    <div class="container-fluid px-4">
        <a href="index.php" class="navbar-brand fw-bold">
            <i class="bi bi-file-earmark-text-fill"></i> FormBuilder
        </a>
        <div class="ms-auto">
            <a href="dashboard.php" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><?php echo sanitize($form['title']); ?></h2>
            <p class="text-muted mb-0"><?php echo count($responses); ?> respons</p>
        </div>
        <?php if (!empty($responses)): ?>
            <a href="export.php?id=<?php echo sanitize($form['id']); ?>" class="btn btn-success">
                <i class="bi bi-download"></i> Export ke CSV
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($responses)): ?>
        <div class="text-center py-5 bg-white rounded">
            <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
            <h4 class="mt-3 text-muted">Belum ada respons</h4>
            <p class="text-muted">Bagikan link formulir untuk mulai menerima respons</p>
            <div class="mt-3">
                <input type="text" class="form-control d-inline-block" style="max-width: 500px;"
                       value="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/view_form.php?id=' . $form['id']; ?>"
                       readonly onclick="this.select()">
                <button class="btn btn-primary ms-2" onclick="copyLink()">
                    <i class="bi bi-clipboard"></i> Salin Link
                </button>
            </div>
        </div>
    <?php else: ?>
        <div class="response-table">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <?php foreach ($form['questions'] as $question): ?>
                                <th><?php echo sanitize($question['title']); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($responses as $index => $response): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($response['submitted_at'])); ?></td>
                                <?php foreach ($form['questions'] as $qIndex => $question): ?>
                                    <td>
                                        <?php 
                                        $key = 'question_' . $qIndex;
                                        if (isset($response['answers'][$key])) {
                                            $answer = $response['answers'][$key];
                                            if (is_array($answer)) {
                                                echo sanitize(implode(', ', $answer));
                                            } else {
                                                echo sanitize($answer);
                                            }
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3 text-center">
            <p class="text-muted">Link formulir:</p>
            <input type="text" class="form-control d-inline-block" style="max-width: 500px;"
                   value="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/view_form.php?id=' . $form['id']; ?>"
                   readonly onclick="this.select()">
            <button class="btn btn-primary ms-2" onclick="copyLink()">
                <i class="bi bi-clipboard"></i> Salin Link
            </button>
        </div>
    <?php endif; ?>
</div>

<script>
function copyLink() {
    const input = document.querySelector('input[readonly]');
    input.select();
    document.execCommand('copy');
    showAlert('Link berhasil disalin', 'success');
}
</script>

<?php include 'includes/footer.php'; ?>
