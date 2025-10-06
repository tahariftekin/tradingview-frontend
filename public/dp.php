<?php
$host = "127.0.0.1";
$user = "bg_user";
$pass = "YeniSifre123!";
$dp   = "birikimglobal";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($host, $user, $pass, $dp);

/* PDO da lazım olursa: */
try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;dbname=birikimglobal;charset=utf8mb4",
        "bg_user",
        "YeniSifre123!",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (Throwable $e) {
    // sessiz geç
}
?>
