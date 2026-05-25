<?php
class AdminController {
    public function index() {
        if (!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_USER'] !== 'admin' || $_SERVER['PHP_AUTH_PW'] !== 'admin123') {
            header('WWW-Authenticate: Basic realm="Admin Panel"');
            header('HTTP/1.0 401 Unauthorized');
            die('Доступ запрещён.');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $pdo = Database::getInstance()->getPdo();
        $stmt = $pdo->query("SELECT a.*, GROUP_CONCAT(pl.language_name SEPARATOR ', ') as languages FROM applications a LEFT JOIN application_languages al ON a.id = al.application_id LEFT JOIN programming_languages pl ON al.language_id = pl.id GROUP BY a.id ORDER BY a.created_at DESC");
        $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $pdo->query("SELECT pl.language_name, COUNT(al.application_id) as count FROM programming_languages pl LEFT JOIN application_languages al ON pl.id = al.language_id GROUP BY pl.id ORDER BY count DESC");
        $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $pdo->query("SELECT COUNT(*) as total FROM applications");
        $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $stmt = $pdo->query("SELECT id, language_name FROM programming_languages ORDER BY language_name");
        $all_languages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $edit_id = $_GET['edit'] ?? null;
        $edit_data = null;
        $edit_languages = [];
        if ($edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt = $pdo->prepare("SELECT language_id FROM application_languages WHERE application_id = ?");
            $stmt->execute([$edit_id]);
            $edit_languages = $stmt->fetchAll(PDO::FETCH_COLUMN);
        }

        $message = $_SESSION['admin_message'] ?? '';
        unset($_SESSION['admin_message']);

        View::render('admin', [
            'applications' => $applications,
            'stats' => $stats,
            'total' => $total,
            'all_languages' => $all_languages,
            'edit_data' => $edit_data,
            'edit_languages' => $edit_languages,
            'message' => $message,
            'csrf_token' => $_SESSION['csrf_token'],
        ]);
    }

    public function delete() {
        if (!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_USER'] !== 'admin') {
            die('Доступ запрещён.');
        }
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Ошибка проверки.');
        }

        $pdo = Database::getInstance()->getPdo();
        $stmt = $pdo->prepare("DELETE FROM application_languages WHERE application_id = ?");
        $stmt->execute([$_POST['delete_id']]);
        $stmt = $pdo->prepare("DELETE FROM applications WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
        $_SESSION['admin_message'] = 'Запись удалена.';
        header('Location: /8/index.php?url=/admin');
        exit();
    }

    public function update() {
        if (!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_USER'] !== 'admin') {
            die('Доступ запрещён.');
        }
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Ошибка проверки.');
        }

        $pdo = Database::getInstance()->getPdo();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE applications SET full_name = ?, phone = ?, email = ?, birth_date = ?, gender = ?, biography = ? WHERE id = ?");
            $stmt->execute([$_POST['full_name'], $_POST['phone'], $_POST['email'], $_POST['birth_date'], $_POST['gender'], $_POST['biography'] ?? '', $_POST['edit_id']]);

            $stmt = $pdo->prepare("DELETE FROM application_languages WHERE application_id = ?");
            $stmt->execute([$_POST['edit_id']]);

            if (!empty($_POST['languages'])) {
                $stmt = $pdo->prepare("INSERT INTO application_languages (application_id, language_id) VALUES (?, ?)");
                foreach ($_POST['languages'] as $lang_id) {
                    $stmt->execute([$_POST['edit_id'], $lang_id]);
                }
            }

            $pdo->commit();
            $_SESSION['admin_message'] = 'Запись обновлена.';
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['admin_message'] = 'Ошибка обновления.';
        }

        header('Location: /8/index.php?url=/admin');
        exit();
    }
}