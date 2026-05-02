<?php
$host = getenv('DB_HOST');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->exec("CREATE TABLE IF NOT EXISTS visits (id INT AUTO_INCREMENT PRIMARY KEY, date DATETIME)");
    $pdo->exec("INSERT INTO visits (date) VALUES (NOW())");
    $count = $pdo->query("SELECT COUNT(*) FROM visits")->fetchColumn();
    echo "PHP + MySQL работает! Визитов: $count";
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage();
}
?>
