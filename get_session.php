<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['user'])) {
    echo json_encode([
        'loggedIn' => true,
        'id' => $_SESSION['user']['id'],
        'name' => $_SESSION['user']['name'],
        'photo' => $_SESSION['user']['photo'] ?? 'default.png',
        'email' => $_SESSION['user']['email']
    ]);
} else {
    echo json_encode(['loggedIn' => false]);
}
?>