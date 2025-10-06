<?php include 'dp.php'; ?>
<?php
session_start();
require_once __DIR__ . '/dp.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$email = trim($_POST['account_number'] ?? '');
$pass  = $_POST['password2'] ?? '';

if ($email === '' || $pass === '') {
    $_SESSION['login_error'] = 'Lütfen e-posta ve şifre giriniz.';
    header('Location: signup.php'); // giriş formunuz hangi sayfadaysa orası
    exit;
}

// 1) e-posta ile kullanıcıyı getir
$stmt = $pdo->prepare('SELECT * FROM kullanicilar WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

$ok = false;
if ($user) {
    // 2) Şifre doğrulama: önce hash kontrolü, değilse düz metin (geçici)
    if (!empty($user['pass']) && strlen($user['pass']) >= 60 && preg_match('~^\$2y\$|\$argon2~', $user['pass'])) {
        // bcrypt/argon gibi hash
        $ok = password_verify($pass, $user['pass']);
    } else {
        // DÜZ METİN – üretimde önerilmez, veri migrasyonu bitene kadar
        $ok = hash_equals((string)$user['pass'], (string)$pass);
    }
}

if ($ok) {
    $_SESSION['kullanici_id']    = $user['id'];
    $_SESSION['kullanici_ad']    = $user['name'];
    $_SESSION['kullanici_soyad'] = $user['surname'];
    $_SESSION['kullanici_email'] = $user['email'];
    $_SESSION['kullanici_phone'] = $user['phone'];

    header('Location: login.php');
    exit;
}

$_SESSION['login_error'] = 'Hatalı email veya şifre!';
header('Location: signup.php');
exit;
