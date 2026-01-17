<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$dbname = 'TEST';
$username = 'postgres';
$password = '123';
$port = "5432";

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Убрали echo, так как он мешает отправке заголовков
    // Включите это только для отладки:
    // echo "<!-- Подключение к БД успешно -->";
    
} catch (PDOException $e) {
    die("ОШИБКА ПОДКЛЮЧЕНИЯ К БАЗЕ ДАННЫХ: " . $e->getMessage());
}
?>