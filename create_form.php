<?php
require_once 'includes/functions.php';

$pageTitle = 'Buat Formulir - FormBuilder';
$editMode = false;
$form = null;

if (isset($_GET['id'])) {
    $form = getFormById($_GET['id']);
    if ($form) {
        $editMode = true;
        $pageTitle = 'Edit Formulir - FormBuilder';
    }
}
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
    <div class="form-card">
        <div class="form-header">
            <input type="text" id="formTitle" class="form-control form-control-lg border-0" 
                   placeholder="Judul Formulir" value="<?php echo $editMode ? sanitize($form['title']) : ''; ?>">
            <textarea id="formDescription" class="form-control border-0 mt-2" 
                      placeholder="Deskripsi formulir" rows="2"><?php echo $editMode ? sanitize($form['description']) : ''; ?></textarea>
        </div>
    </div>

    <div id="questionsContainer">
        <?php if ($editMode && isset($form['questions'])): ?>
            <?php foreach ($form['questions'] as $index => $question): ?>
                <div class="question-card" data-question-index="<?php echo $index; ?>">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <input type="text" class="form-control question-title" 
                                   placeholder="Pertanyaan" value="<?php echo sanitize($question['title']); ?>">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select question-type">
                                <option value="text" <?php echo $question['type'] === 'text' ? 'selected' : ''; ?>>Text Pendek</option>
                                <option value="textarea" <?php echo $question['type'] === 'textarea' ? 'selected' : ''; ?>>Text Panjang</option>
                                <option value="radio" <?php echo $question['type'] === 'radio' ? 'selected' : ''; ?>>Pilihan Ganda</option>
                                <option value="checkbox" <?php echo $question['type'] === 'checkbox' ? 'selected' : ''; ?>>Checkbox</option>
                                <option value="dropdown" <?php echo $question['type'] === 'dropdown' ? 'selected' : ''; ?>>Dropdown</option>
                            </select>
                        </div>
                        <div class="col-md-1 text-end">
                            <button class="btn btn-sm btn-outline-danger delete-question" onclick="deleteQuestion(this)">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="options-container">
                        <?php if (in_array($question['type'], ['radio', 'checkbox', 'dropdown']) && isset($question['options'])): ?>
                            <?php foreach ($question['options'] as $option): ?>
                                <div class="option-input mb-2">
                                    <input type="text" class="form-control form-control-sm" 
                                           placeholder="Opsi" value="<?php echo sanitize($option); ?>">
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-2">
                        <div class="form-check">
                            <input class="form-check-input question-required" type="checkbox" 
                                   <?php echo isset($question['required']) && $question['required'] ? 'checked' : ''; ?>>
                            <label class="form-check-label">Wajib diisi</label>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <button class="add-question-btn" onclick="addQuestion()">
        <i class="bi bi-plus-circle"></i> Tambah Pertanyaan
    </button>

    <div class="mt-4 text-center">
        <button class="btn btn-primary btn-lg px-5" onclick="saveForm()">
            <i class="bi bi-save"></i> <?php echo $editMode ? 'Perbarui' : 'Simpan'; ?> Formulir
        </button>
    </div>
</div>

<script>
let questionCount = <?php echo $editMode && isset($form['questions']) ? count($form['questions']) : 0; ?>;

function addQuestion() {
    const container = document.getElementById('questionsContainer');
    const questionCard = document.createElement('div');
    questionCard.className = 'question-card';
    questionCard.setAttribute('data-question-index', questionCount);
    questionCard.innerHTML = `
        <div class="row mb-3">
            <div class="col-md-8">
                <input type="text" class="form-control question-title" placeholder="Pertanyaan">
            </div>
            <div class="col-md-3">
                <select class="form-select question-type" onchange="handleTypeChange(this)">
                    <option value="text">Text Pendek</option>
                    <option value="textarea">Text Panjang</option>
                    <option value="radio">Pilihan Ganda</option>
                    <option value="checkbox">Checkbox</option>
                    <option value="dropdown">Dropdown</option>
                </select>
            </div>
            <div class="col-md-1 text-end">
                <button class="btn btn-sm btn-outline-danger delete-question" onclick="deleteQuestion(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
        <div class="options-container"></div>
        <div class="mt-2">
            <div class="form-check">
                <input class="form-check-input question-required" type="checkbox">
                <label class="form-check-label">Wajib diisi</label>
            </div>
        </div>
    `;
    container.appendChild(questionCard);
    questionCount++;
}

function handleTypeChange(select) {
    const questionCard = select.closest('.question-card');
    const optionsContainer = questionCard.querySelector('.options-container');
    const type = select.value;
    
    if (['radio', 'checkbox', 'dropdown'].includes(type)) {
        optionsContainer.innerHTML = `
            <div class="option-input mb-2">
                <input type="text" class="form-control form-control-sm" placeholder="Opsi 1">
            </div>
            <div class="option-input mb-2">
                <input type="text" class="form-control form-control-sm" placeholder="Opsi 2">
            </div>
            <button class="btn btn-sm btn-outline-secondary" onclick="addOption(this)">
                <i class="bi bi-plus"></i> Tambah Opsi
            </button>
        `;
    } else {
        optionsContainer.innerHTML = '';
    }
}

function addOption(button) {
    const optionsContainer = button.parentElement;
    const optionCount = optionsContainer.querySelectorAll('.option-input').length + 1;
    const optionDiv = document.createElement('div');
    optionDiv.className = 'option-input mb-2';
    optionDiv.innerHTML = `<input type="text" class="form-control form-control-sm" placeholder="Opsi ${optionCount}">`;
    button.parentElement.insertBefore(optionDiv, button);
}

function deleteQuestion(button) {
    if (confirm('Hapus pertanyaan ini?')) {
        button.closest('.question-card').remove();
    }
}

function saveForm() {
    const title = document.getElementById('formTitle').value.trim();
    const description = document.getElementById('formDescription').value.trim();
    
    if (!title) {
        showAlert('Judul formulir tidak boleh kosong', 'danger');
        return;
    }
    
    const questions = [];
    document.querySelectorAll('.question-card').forEach(card => {
        const questionTitle = card.querySelector('.question-title').value.trim();
        const type = card.querySelector('.question-type').value;
        const required = card.querySelector('.question-required').checked;
        
        if (!questionTitle) return;
        
        const question = {
            title: questionTitle,
            type: type,
            required: required
        };
        
        if (['radio', 'checkbox', 'dropdown'].includes(type)) {
            const options = [];
            card.querySelectorAll('.option-input input').forEach(input => {
                const opt = input.value.trim();
                if (opt) options.push(opt);
            });
            question.options = options;
        }
        
        questions.push(question);
    });
    
    if (questions.length === 0) {
        showAlert('Tambahkan minimal satu pertanyaan', 'danger');
        return;
    }
    
    const formData = {
        title: title,
        description: description,
        questions: questions
        <?php if ($editMode): ?>
        , id: '<?php echo $form['id']; ?>'
        <?php endif; ?>
    };
    
    fetch('api/save_form.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Formulir berhasil disimpan', 'success');
            setTimeout(() => window.location.href = 'dashboard.php', 1000);
        } else {
            showAlert('Gagal menyimpan formulir', 'danger');
        }
    });
}

// Initialize type change handlers for existing questions
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.question-type').forEach(select => {
        select.addEventListener('change', function() {
            handleTypeChange(this);
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
