<?php
require_once 'config.php';

function readForms() {
    $data = file_get_contents(FORMS_FILE);
    return json_decode($data, true) ?: [];
}

function writeForms($forms) {
    return file_put_contents(FORMS_FILE, json_encode($forms, JSON_PRETTY_PRINT));
}

function readResponses() {
    $data = file_get_contents(RESPONSES_FILE);
    return json_decode($data, true) ?: [];
}

function writeResponses($responses) {
    return file_put_contents(RESPONSES_FILE, json_encode($responses, JSON_PRETTY_PRINT));
}

function generateId() {
    return uniqid('', true);
}

function getFormById($formId) {
    $forms = readForms();
    foreach ($forms as $form) {
        if ($form['id'] === $formId) {
            return $form;
        }
    }
    return null;
}

function getResponsesByFormId($formId) {
    $responses = readResponses();
    $formResponses = [];
    foreach ($responses as $response) {
        if ($response['form_id'] === $formId) {
            $formResponses[] = $response;
        }
    }
    return $formResponses;
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function sanitizeCsvCell($value) {
    if (is_array($value)) {
        return array_map('sanitizeCsvCell', $value);
    }
    
    $value = (string)$value;
    
    if (strlen($value) > 0) {
        $firstChar = $value[0];
        if (in_array($firstChar, ['=', '+', '-', '@', "\t", "\r"])) {
            $value = "'" . $value;
        }
    }
    
    return $value;
}
