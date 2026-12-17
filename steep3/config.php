
<?php
session_start();

$host = "localhost";
$db = "school_canteen";
$user = "root";
$password = ""; // Ако нямаш парола за MySQL, остави празно

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Грешка при връзката с базата данни: " . $e->getMessage());
}
?>

