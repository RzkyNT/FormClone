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

$pageTitle = sanitize($form['title']);
$submitted = isset($_GET['submitted']);
?>

<?php include 'includes/header.php'; ?>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
    <div class="container-fluid px-4">
        <a href="index.php" class="navbar-brand fw-bold">
            <i class="bi bi-file-earmark-text-fill"></i> FormBuilder
        </a>
    </div>
</nav>

<div class="container mt-4 mb-5" style="max-width: 800px;">
    <?php if ($submitted): ?>
        <div class="form-card text-center py-5">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            <h3 class="mt-3">Respons Anda telah dikirim</h3>
            <p class="text-muted">Terima kasih telah mengisi formulir ini</p>
            <a href="index.php" class="btn btn-primary mt-3">Kembali ke Halaman Utama</a>
        </div>
    <?php else: ?>
        <div class="form-card">
            <div class="form-header">
                <h2><?php echo sanitize($form['title']); ?></h2>
                <?php if (!empty($form['description'])): ?>
                    <p class="text-muted"><?php echo nl2br(sanitize($form['description'])); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <form id="responseForm">
            <?php foreach ($form['questions'] as $index => $question): ?>
                <div class="question-card">
                    <label class="form-label">
                        <?php echo sanitize($question['title']); ?>
                        <?php if (isset($question['required']) && $question['required']): ?>
                            <span class="text-danger">*</span>
                        <?php endif; ?>
                    </label>
                    
                    <?php if ($question['type'] === 'text'): ?>
                        <input type="text" class="form-control" name="question_<?php echo $index; ?>" 
                               <?php echo isset($question['required']) && $question['required'] ? 'required' : ''; ?>>
                    
                    <?php elseif ($question['type'] === 'textarea'): ?>
                        <textarea class="form-control" name="question_<?php echo $index; ?>" rows="4"
                                  <?php echo isset($question['required']) && $question['required'] ? 'required' : ''; ?>></textarea>
                    
                    <?php elseif ($question['type'] === 'radio'): ?>
                        <?php foreach ($question['options'] as $optIndex => $option): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" 
                                       name="question_<?php echo $index; ?>" 
                                       id="q<?php echo $index; ?>_opt<?php echo $optIndex; ?>"
                                       value="<?php echo sanitize($option); ?>"
                                       <?php echo isset($question['required']) && $question['required'] ? 'required' : ''; ?>>
                                <label class="form-check-label" for="q<?php echo $index; ?>_opt<?php echo $optIndex; ?>">
                                    <?php echo sanitize($option); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    
                    <?php elseif ($question['type'] === 'checkbox'): ?>
                        <?php foreach ($question['options'] as $optIndex => $option): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="question_<?php echo $index; ?>[]" 
                                       id="q<?php echo $index; ?>_opt<?php echo $optIndex; ?>"
                                       value="<?php echo sanitize($option); ?>">
                                <label class="form-check-label" for="q<?php echo $index; ?>_opt<?php echo $optIndex; ?>">
                                    <?php echo sanitize($option); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    
                    <?php elseif ($question['type'] === 'dropdown'): ?>
                        <select class="form-select" name="question_<?php echo $index; ?>"
                                <?php echo isset($question['required']) && $question['required'] ? 'required' : ''; ?>>
                            <option value="">Pilih...</option>
                            <?php foreach ($question['options'] as $option): ?>
                                <option value="<?php echo sanitize($option); ?>">
                                    <?php echo sanitize($option); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="text-center mt-4">
                <button type="submit" class="submit-form-btn">
                    Kirim
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
document.getElementById('responseForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const responses = {};
    
    for (let [key, value] of formData.entries()) {
        if (key.endsWith('[]')) {
            const cleanKey = key.replace('[]', '');
            if (!responses[cleanKey]) {
                responses[cleanKey] = [];
            }
            responses[cleanKey].push(value);
        } else {
            responses[key] = value;
        }
    }
    
    fetch('api/submit_response.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            form_id: '<?php echo $form['id']; ?>',
            responses: responses
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'view_form.php?id=<?php echo $form['id']; ?>&submitted=1';
        } else {
            showAlert('Gagal mengirim respons', 'danger');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
