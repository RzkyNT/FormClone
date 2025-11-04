<?php
require_once '../includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

$forms = readForms();
$newForms = array_filter($forms, function($form) use ($input) {
    return $form['id'] !== $input['id'];
});

if (writeForms(array_values($newForms))) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus']);
}
