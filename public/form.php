<?php
include 'dp.php';

$namee    = $_POST['name'];
$surname    = $_POST['surname'];
$email = $_POST['email'];
$pass = $_POST['c2password'];
$country_code = $_POST['country_code'];
$numberr = $_POST['numberr'];
$plus = $country_code+$numberr;

$sql = "INSERT INTO kullanicilar (name, surname, email, pass, phone) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $namee, $surname, $email, $pass, $plus);
$stmt->execute();

echo "Registration successful!";
?>