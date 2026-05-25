<?php
session_start();
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = 'Ошибка проверки.';
    } else {
        $pdo = Database::getInstance()->getPdo();
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM applications WHERE username = ?");
        $stmt->execute([trim($_POST['username'])]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && Auth::verifyPassword($_POST['password'], $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: profile.php');
            exit();
        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
}

require_once __DIR__ . '/templates/login.php';