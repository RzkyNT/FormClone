<?php
require_once '../includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['form_id']) || !isset($input['responses'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$responses = readResponses();

$newResponse = [
    'id' => generateId(),
    'form_id' => $input['form_id'],
    'answers' => $input['responses'],
    'submitted_at' => date('Y-m-d H:i:s')
];

$responses[] = $newResponse;

if (writeResponses($responses)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan respons']);
}
