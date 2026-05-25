<?php
$error = $error ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="/8/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="/8/" class="logo">IT<span>Service</span></a>
            <ul class="nav-menu">
                <li class="nav-item"><a href="/8/" class="nav-link">Главная</a></li>
            </ul>
        </div>
    </nav>
    <section style="padding: 8rem 0 5rem;">
        <div class="container" style="max-width: 400px;">
            <h2>Вход</h2>
            <?php if ($error): ?>
                <p style="color: red;"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <p><input type="text" name="username" placeholder="Логин" required style="width:100%;padding:10px;margin-bottom:10px;"></p>
                <p><input type="password" name="password" placeholder="Пароль" required style="width:100%;padding:10px;margin-bottom:10px;"></p>
                <p><button type="submit" class="btn" style="width:100%;">Войти</button></p>
            </form>
        </div>
    </section>
</body>
</html>