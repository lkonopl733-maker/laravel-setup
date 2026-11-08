<?php
session_start();
require_once 'config.php';

$errors = [];
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $email    = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    // Проста валідація
    if (empty($username)) {
        $errors[] = "Введіть ім'я користувача";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Введіть коректний email";
    }
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Пароль має бути не менше 6 символів";
    }

    if (empty($errors)) {
        // Перевірка, чи існує вже такий користувач
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Користувач з таким іменем або email вже існує";
        } else {
            // Хешуємо пароль за допомогою md5 (як у практиці)
            $hashed_password = md5($password);

            // Підготовлений запит на вставку
            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed_password);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Реєстрація успішна! Тепер можете увійти.";
            } else {
                $errors[] = "Помилка при реєстрації: " . mysqli_error($conn);
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; padding: 20px; }
        .error { color: #d32f2f; margin-bottom: 8px; }
        .success { color: #388e3c; margin-bottom: 8px; }
        label { display: block; margin-top: 12px; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; margin-top: 18px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        a { display: block; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    <h2>Реєстрація користувача</h2>

    <?php foreach ($errors as $error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Ім'я користувача:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($username ?? '') ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>

        <label>Пароль:</label>
        <input type="password" name="password" required>

        <button type="submit">Зареєструватися</button>
    </form>

    <a href="login.php">Вже маєте акаунт? Увійти</a>
</body>
</html>