<?php
session_start();
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Validator.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pdo = Database::getInstance()->getPdo();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = 'Ошибка проверки.';
    } else {
        $errors = Validator::validateApplication($_POST);
        if (empty($errors)) {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("UPDATE applications SET full_name=?, phone=?, email=?, birth_date=?, gender=?, biography=? WHERE id=?");
                $stmt->execute([$_POST['full_name'], $_POST['phone'], $_POST['email'], $_POST['birth_date'], $_POST['gender'], $_POST['biography'] ?? '', $_SESSION['user_id']]);
                $stmt = $pdo->prepare("DELETE FROM application_languages WHERE application_id=?");
                $stmt->execute([$_SESSION['user_id']]);
                if (!empty($_POST['languages'])) {
                    $stmt = $pdo->prepare("INSERT INTO application_languages (application_id, language_id) VALUES (?, ?)");
                    foreach ($_POST['languages'] as $lid) $stmt->execute([$_SESSION['user_id'], $lid]);
                }
                $pdo->commit();
                $message = 'Данные обновлены.';
            } catch (PDOException $e) {
                $pdo->rollBack();
                $message = 'Ошибка.';
            }
        } else {
            $message = implode('<br>', $errors);
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM applications WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT language_id FROM application_languages WHERE application_id=?");
$stmt->execute([$_SESSION['user_id']]);
$user_langs = $stmt->fetchAll(PDO::FETCH_COLUMN);

$stmt = $pdo->query("SELECT id, language_name FROM programming_languages ORDER BY language_name");
$languages = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/templates/profile.php';