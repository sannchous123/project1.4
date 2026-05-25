<?php
$users = $users ?? [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 6px; font-size: 12px; }
        th { background: #eee; }
        a { color: blue; }
    </style>
</head>
<body>
    <h1>Админ-панель</h1>
    <p><a href="/8/">Главная</a></p>
    <h2>Пользователи (<?= count($users) ?>)</h2>
    <table>
        <tr><th>ID</th><th>Логин</th><th>ФИО</th><th>Телефон</th><th>Email</th><th>Дата рождения</th><th>Пол</th></tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['username'] ?? '-') ?></td>
                <td><?= htmlspecialchars($u['full_name']) ?></td>
                <td><?= htmlspecialchars($u['phone']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['birth_date'] ?></td>
                <td><?= $u['gender'] == 'male' ? 'М' : ($u['gender'] == 'female' ? 'Ж' : 'Д') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>