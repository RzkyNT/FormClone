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

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . sanitize($form['title']) . '_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');

fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

$headers = ['No', 'Waktu'];
foreach ($form['questions'] as $question) {
    $headers[] = sanitizeCsvCell($question['title']);
}
fputcsv($output, $headers);

foreach ($responses as $index => $response) {
    $row = [
        $index + 1,
        date('d/m/Y H:i', strtotime($response['submitted_at']))
    ];
    
    foreach ($form['questions'] as $qIndex => $question) {
        $key = 'question_' . $qIndex;
        if (isset($response['answers'][$key])) {
            $answer = $response['answers'][$key];
            if (is_array($answer)) {
                $row[] = sanitizeCsvCell(implode(', ', $answer));
            } else {
                $row[] = sanitizeCsvCell($answer);
            }
        } else {
            $row[] = '';
        }
    }
    
    fputcsv($output, $row);
}

fclose($output);
exit;
