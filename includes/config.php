<?php
// Configuration
define('DATA_DIR', __DIR__ . '/../data');
define('FORMS_FILE', DATA_DIR . '/forms.json');
define('RESPONSES_FILE', DATA_DIR . '/responses.json');

// Initialize data files if they don't exist
if (!file_exists(DATA_DIR)) {
    mkdir(DATA_DIR, 0777, true);
}

if (!file_exists(FORMS_FILE)) {
    file_put_contents(FORMS_FILE, json_encode([]));
}

if (!file_exists(RESPONSES_FILE)) {
    file_put_contents(RESPONSES_FILE, json_encode([]));
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
