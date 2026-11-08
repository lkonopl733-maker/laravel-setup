<?php
session_start();

// Перевірка авторизації
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Ласкаво просимо</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; text-align: center; }
        .logout { display: inline-block; margin-top: 25px; padding: 10px 25px; background: #f44336; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Ласкаво просимо, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <p>Ви успішно увійшли в систему.</p>
    <p>Це захищена сторінка. Доступ мають тільки авторизовані користувачі.</p>

    <a href="logout.php" class="logout">Вийти</a>
</body>
</html>