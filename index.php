<?php
session_start();

$fields = ['nama', 'ic', 'email', 'tarikh', 'masa', 'sebab'];

$data = $_SESSION['form_data'] ?? [];
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['errors']);

$view = $_GET['view'] ?? '';

if ($view === 'session') {
    $data = $_SESSION['form_data'] ?? [];
}

if ($view === 'cookies') {
    $data = [];

    foreach ($fields as $field) {
        if (isset($_COOKIE[$field])) {
            $data[$field] = $_COOKIE[$field];
        }
    }
}

if ($view === 'mysql') {
    $data = [];

    $conn = new mysqli("localhost", "root", "", "borang_permohonan");

    if (!$conn->connect_error) {
        $result = $conn->query(
            "SELECT nama, ic, email, tarikh, masa, sebab
             FROM permohonan
             LIMIT 1"
        );

        if ($result && $result->num_rows > 0) {
            $data = $result->fetch_assoc();
        }

        $conn->close();
    }
}

function old($data, $field) {
    return htmlspecialchars($data[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

function errorMessage($errors, $field) {
    if (isset($errors[$field])) {
        return '<div class="text-danger">' .
            htmlspecialchars($errors[$field]) .
            '</div>';
    }

    return '';
}

require 'borang.view.php';
?>