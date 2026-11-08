<?php
session_start();
require_once 'config.php';

// Якщо вже авторизований — одразу на welcome
if (isset($_SESSION['user_id'])) {
    header("Location: welcome.php");
    exit;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $password = $_POST["password"] ?? '';

    if (empty($username) || empty($password)) {
        $errors[] = "Заповніть всі поля";
    } else {
        // Підготовлений запит
        $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && md5($password) === $user['password']) {
            // Успішний вхід
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: welcome.php");
            exit;
        } else {
            $errors[] = "Невірне ім'я користувача або пароль";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Авторизація</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; padding: 20px; }
        .error { color: #d32f2f; margin-bottom: 8px; }
        label { display: block; margin-top: 12px; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; margin-top: 18px; background: #2196F3; color: white; border: none; cursor: pointer; }
        a { display: block; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    <h2>Вхід в систему</h2>

    <?php foreach ($errors as $error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="">
        <label>Ім'я користувача:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($username ?? '') ?>" required>

        <label>Пароль:</label>
        <input type="password" name="password" required>

        <button type="submit">Увійти</button>
    </form>

    <a href="register.php">Немає акаунту? Зареєструватися</a>
</body>
</html>