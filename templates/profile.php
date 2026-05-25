<?php
$user = $user ?? [];
$languages = $languages ?? [];
$user_langs = $user_langs ?? [];
$message = $message ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="/8/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="/8/" class="logo">IT<span>Service</span></a>
            <ul class="nav-menu">
                <li class="nav-item"><a href="/8/" class="nav-link">Главная</a></li>
                <li class="nav-item"><a href="/8/logout.php" class="nav-link">Выйти</a></li>
            </ul>
        </div>
    </nav>
    <section style="padding: 8rem 0 5rem;">
        <div class="container" style="max-width: 500px;">
            <h2>Личный кабинет</h2>
            <p>Вы: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
            <?php if ($message): ?>
                <p style="color: <?= strpos($message, 'обновлены') !== false ? 'green' : 'red' ?>;"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <p><input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required style="width:100%;padding:8px;"></p>
                <p><input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required style="width:100%;padding:8px;"></p>
                <p><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required style="width:100%;padding:8px;"></p>
                <p><input type="date" name="birth_date" value="<?= htmlspecialchars($user['birth_date']) ?>" required style="width:100%;padding:8px;"></p>
                <p>
                    <label><input type="radio" name="gender" value="male" <?= ($user['gender'] ?? '') == 'male' ? 'checked' : '' ?>> М</label>
                    <label><input type="radio" name="gender" value="female" <?= ($user['gender'] ?? '') == 'female' ? 'checked' : '' ?>> Ж</label>
                    <label><input type="radio" name="gender" value="other" <?= ($user['gender'] ?? '') == 'other' ? 'checked' : '' ?>> Д</label>
                </p>
                <p><select name="languages[]" multiple size="6" required style="width:100%;">
                    <?php foreach ($languages as $l): ?>
                        <option value="<?= $l['id'] ?>" <?= in_array($l['id'], $user_langs) ? 'selected' : '' ?>><?= htmlspecialchars($l['language_name']) ?></option>
                    <?php endforeach; ?>
                </select></p>
                <p><textarea name="biography" style="width:100%;"><?= htmlspecialchars($user['biography'] ?? '') ?></textarea></p>
                <p><button type="submit" class="btn" style="width:100%;">Сохранить</button></p>
            </form>
        </div>
    </section>
</body>
</html>