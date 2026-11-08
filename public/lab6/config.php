<?php
// config.php
$host = "localhost";
$user = "root";
$password = "";          // ваш пароль від MySQL
$dbname = "users_db";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Помилка підключення: " . mysqli_connect_error());
}

// Встановлюємо кодування
mysqli_set_charset($conn, "utf8mb4");