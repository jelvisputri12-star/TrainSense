
<?php

$localConfigPath = __DIR__ . "/../config/local.php";
if (!is_file($localConfigPath)) {
    exit("Local configuration is missing. Copy config/local.example.php to config/local.php and set your local values.");
}
$localConfig = require $localConfigPath;
$databaseConfig = $localConfig["database"] ?? [];
$host = $databaseConfig["host"] ?? "localhost";
$dbname = $databaseConfig["name"] ?? "";
$username = $databaseConfig["username"] ?? "";
$password = $databaseConfig["password"] ?? "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    exit("Database connection failed.");

}
