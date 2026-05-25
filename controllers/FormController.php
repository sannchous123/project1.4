<?php
class FormController {
    public function index() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $pdo = Database::getInstance()->getPdo();
        $stmt = $pdo->query("SELECT id, language_name FROM programming_languages ORDER BY language_name");
        $languages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $cookie_errors = [];
        if (isset($_COOKIE['form_errors'])) {
            $cookie_errors = json_decode($_COOKIE['form_errors'], true) ?: [];
            setcookie('form_errors', '', time() - 3600, '/', '', true, true);
        }

        $cookie_old = [];
        if (isset($_COOKIE['form_old_values'])) {
            $cookie_old = json_decode($_COOKIE['form_old_values'], true) ?: [];
            setcookie('form_old_values', '', time() - 3600, '/', '', true, true);
        }

        $saved_data = [];
        if (isset($_COOKIE['form_saved_data'])) {
            $saved_data = json_decode($_COOKIE['form_saved_data'], true) ?: [];
        }

        $merged_old = $cookie_old ?: $saved_data;
        $message = $_SESSION['success_message'] ?? '';
        unset($_SESSION['success_message']);

        View::render('form', [
            'languages' => $languages,
            'errors' => $cookie_errors,
            'old' => $merged_old,
            'message' => $message,
            'csrf_token' => $_SESSION['csrf_token'],
        ]);
    }

    public function loginPage() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $error = $_SESSION['login_error'] ?? '';
        unset($_SESSION['login_error']);
        View::render('login', ['error' => $error, 'csrf_token' => $_SESSION['csrf_token']]);
    }

    public function login() {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $_SESSION['login_error'] = 'Ошибка проверки формы.';
            header('Location: /8/index.php?url=/login');
            exit();
        }

        $pdo = Database::getInstance()->getPdo();
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM applications WHERE username = ?");
        $stmt->execute([trim($_POST['username'])]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && Auth::verifyPassword($_POST['password'], $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: /8/index.php?url=/profile');
        } else {
            $_SESSION['login_error'] = 'Неверный логин или пароль.';
            header('Location: /8/index.php?url=/login');
        }
        exit();
    }

    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /8/index.php?url=/login');
            exit();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $pdo = Database::getInstance()->getPdo();
        $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("SELECT language_id FROM application_languages WHERE application_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user['languages'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $stmt = $pdo->query("SELECT id, language_name FROM programming_languages ORDER BY language_name");
        $languages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $message = $_SESSION['profile_message'] ?? '';
        unset($_SESSION['profile_message']);

        View::render('profile', [
            'user' => $user,
            'languages' => $languages,
            'message' => $message,
            'csrf_token' => $_SESSION['csrf_token'],
        ]);
    }

    public function updateProfile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /8/index.php?url=/login');
            exit();
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Ошибка проверки формы.');
        }

        $errors = Validator::validateApplication($_POST);
        if (!empty($errors)) {
            $_SESSION['profile_message'] = implode('<br>', $errors);
            header('Location: /8/index.php?url=/profile');
            exit();
        }

        $pdo = Database::getInstance()->getPdo();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE applications SET full_name = ?, phone = ?, email = ?, birth_date = ?, gender = ?, biography = ? WHERE id = ?");
            $stmt->execute([$_POST['full_name'], $_POST['phone'], $_POST['email'], $_POST['birth_date'], $_POST['gender'], $_POST['biography'] ?? '', $_SESSION['user_id']]);

            $stmt = $pdo->prepare("DELETE FROM application_languages WHERE application_id = ?");
            $stmt->execute([$_SESSION['user_id']]);

            if (!empty($_POST['languages'])) {
                $stmt = $pdo->prepare("INSERT INTO application_languages (application_id, language_id) VALUES (?, ?)");
                foreach ($_POST['languages'] as $lang_id) {
                    $stmt->execute([$_SESSION['user_id'], $lang_id]);
                }
            }

            $pdo->commit();
            $_SESSION['profile_message'] = 'Данные обновлены.';
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['profile_message'] = 'Ошибка сохранения.';
        }

        header('Location: /8/index.php?url=/profile');
        exit();
    }

    public function report() {
    $text = file_get_contents(__DIR__ . '/../audit_report.txt');
    $lines = explode("\n", $text);

    $pdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n";
    $pages = [];
    $pageNum = 0;

    $chunks = array_chunk($lines, 60);
    foreach ($chunks as $chunk) {
        $pageNum++;
        $content = implode("\n", $chunk);
        $content = str_replace(['\\', '(', ')', "\r"], ['\\\\', '\\(', '\\)', ''], $content);
        $stream = "BT /F1 10 Tf 50 750 Td 12 TL " . implode('\n', array_map(function($l) { return "T* (" . $l . ") Tj"; }, explode('\n', $content))) . " ET";
        $streamObj = count($pages) + 4;
        $pages[] = "3 0 obj<</Type/Page/Parent 2 0 R/Contents $streamObj 0 R/Resources<</Font<</F1<</Type/Font/Subtype/Type1/BaseFont/Courier>>>>>>>>endobj";
        $pages[] = "$streamObj 0 obj<</Length " . strlen($stream) . ">>stream\n$stream\nendstream\nendobj";
    }

    $pdf .= "2 0 obj<</Type/Pages/Kids[" . implode(' ', array_map(function($n) { return ($n * 2 + 1) . " 0 R"; }, array_keys($chunks))) . "]/Count $pageNum>>endobj\n";
    $pdf .= implode("\n", $pages);
    $pdf .= "xref\n0 " . (count($pages) + 4) . "\n0000000000 65535 f \n0000000009 00000 n \n0000000150 00000 n \n";
    $offset = 250;
    for ($i = 3; $i < count($pages) + 3; $i++) {
        $pdf .= str_pad($offset, 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        $offset += strlen($pages[$i - 3]) + 1;
    }
    $pdf .= "trailer<</Size " . (count($pages) + 4) . "/Root 1 0 R>>\nstartxref\n$offset\n%%EOF";

    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="audit_report.pdf"');
    echo $pdf;
    exit();
}
}