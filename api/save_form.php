<?php
require_once '../includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['title']) || !isset($input['questions'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$forms = readForms();

if (isset($input['id'])) {
    // Update existing form
    $updated = false;
    foreach ($forms as $key => $form) {
        if ($form['id'] === $input['id']) {
            $forms[$key]['title'] = $input['title'];
            $forms[$key]['description'] = $input['description'] ?? '';
            $forms[$key]['questions'] = $input['questions'];
            $forms[$key]['updated_at'] = date('Y-m-d H:i:s');
            $updated = true;
            break;
        }
    }
    
    if (!$updated) {
        echo json_encode(['success' => false, 'message' => 'Form tidak ditemukan']);
        exit;
    }
} else {
    // Create new form
    $newForm = [
        'id' => generateId(),
        'title' => $input['title'],
        'description' => $input['description'] ?? '',
        'questions' => $input['questions'],
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    $forms[] = $newForm;
}

if (writeForms($forms)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan']);
}
