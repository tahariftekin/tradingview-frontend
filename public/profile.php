<?php include 'dp.php'; ?>
<?php
session_start();
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: profile.php");
    exit;
}

$message = "";

// Veritabanı bağlantısı




$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dp;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

$user_id = $_SESSION['kullanici_id'];

// Çıkış işlemi
if (isset($_POST['logout'])) {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("Location: index.php");
    exit;
}

// ✅ PRG: Yönlendirme sonrası mesaj gösterimi
if (isset($_SESSION['form_message'])) {
    $message = $_SESSION['form_message'];
    unset($_SESSION['form_message']);
}

// Mevcut bilgileri çek
function getUserFinance($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT bank_name, bank_iban, trc20, meta_id FROM kullanicilar WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch() ?: ['bank_name' => '', 'bank_iban' => '', 'trc20' => '', 'meta_id' => ''];
}

$userData = getUserFinance($pdo, $user_id);
$bank_name_db = $userData['bank_name'] ?? '';
$iban_db      = $userData['bank_iban'] ?? '';
$trc20_db     = $userData['trc20'] ?? '';
$meta_id_db   = $userData['meta_id'] ?? '';

// Form işlemleri
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['logout'])) {
    $account_type = $_POST['account_type'] ?? '';
    $bank_name    = $_POST['bank_name'] ?? null;
    $iban         = $_POST['iban'] ?? null;
    $usdt_trc20   = $_POST['usdt_trc20'] ?? null;

    if ($account_type === 'bank') {
        if (empty($bank_name) || empty($iban)) {
            $_SESSION['form_message'] = "Lütfen banka bilgilerini eksiksiz doldurun.";
        } else {
            $iban_sanitized = strtoupper(preg_replace('/\s+/', '', $iban));
            if (!preg_match('/^TR\d{24}$/', $iban_sanitized)) {
                $_SESSION['form_message'] = "Geçersiz IBAN formatı. IBAN, 'TR' ile başlamalı ve ardından 24 rakam gelmelidir (boşluksuz toplam 26 karakter).";
            } else {
                $sql = "UPDATE kullanicilar SET bank_name = ?, bank_iban = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$bank_name, $iban_sanitized, $user_id]);
                $_SESSION['form_message'] = "Banka bilgileri başarıyla kaydedildi.";
            }
        }
    } elseif ($account_type === 'crypto') {
        if (empty($usdt_trc20)) {
            $_SESSION['form_message'] = "Lütfen TRC20 cüzdan adresini girin.";
        } else {
            $sql = "UPDATE kullanicilar SET trc20 = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$usdt_trc20, $user_id]);
            $_SESSION['form_message'] = "Kripto cüzdan bilgisi başarıyla kaydedildi.";
        }
    } else {
        $_SESSION['form_message'] = "Lütfen hesap türünü seçin.";
    }

    // ✅ PRG yönlendirmesi
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <link rel="icon" href="img/icon-1.png" type="image/png" width="80px">
    <title>Birikim Finans</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
        }
        .profile-container h2 {
            text-align: center;
            color: #0d1b4c;
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 500;
            margin-top: 10px;
            color: #0d1b4c;
        }
        .btn-primary {
            background-color: #5037f2;
            border: none;
            font-weight: bold;
            padding: 10px 25px;
            border-radius: 6px;
        }
        .btn-primary:hover {
            background-color: #3a28b6;
        }
        .form-control, .readonly {
            border-radius: 6px;
            border: 1px solid #d1d5db;
            width: 100%;
            padding: 10px;
            font-size: 14px;
        }
        .readonly {
            background-color: #eee;
        }
        .navbar,
        .navbar-brand h2 {
            color: #0d1b4c !important;
        }
        .alert { margin: 15px 0 0; }
    </style>
</head>
<body>
<!-- Spinner Start -->
<div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-grow text-primary" role="status"></div>
</div>
<!-- Spinner End -->

<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0 px-4 px-lg-5">
    <a href="login.php" class="navbar-brand d-flex align-items-center">
        <h2 class="m-0 text-primary"><img class="img-fluid me-2" src="img/icon-1.png" alt=""
                style="width: 80px;">Birikim Finans</h2>
    </a>
    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="d-lg-inline-flex align-items-center navbar-nav ms-auto py-4 py-lg-0">
            <a type="submit" class="btn btn-primary py-2 px-4 ms-3" style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="login.php">Ana Sayfa</a>
            <a type="submit" class="btn btn-primary py-2 px-4 ms-3" style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="profile.php">Profil</a>
            <a type="submit" class="btn btn-primary py-2 px-4 ms-3" style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="upload.php">Dosya Yükle</a>
            <div class="nav-item dropdown">
                <button type="submit" class="btn btn-primary py-2 px-4 ms-3" data-bs-toggle="dropdown" style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;">Talep</button>
                <div class="dropdown-menu shadow-sm m-0">
                    <a type="submit" class="btn btn-primary dropdown-item" style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="yatirim_talebi.php">Yatırım Talebi</a>
                    <a type="submit" class="btn btn-primary dropdown-item" style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="cekim_talebi.php">Çekim Talebi</a>
                </div>
            </div>
            <!--<div class="nav-item dropdown">
                    <button type="submit" class="btn btn-primary py-2 px-4 ms-3" data-bs-toggle="dropdown"style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;">Geçmiş</button>
                    <div class="dropdown-menu shadow-sm m-0">
                        <a type="submit" class="btn btn-primary dropdown-item"style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="yatirim_history.php">Onaylanan Yatırım Geçmişi</a>
                        <a type="submit" class="btn btn-primary dropdown-item"style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="cekim_history.php">Çekim Geçmişi</a>
                    </div>
                </div>-->
            <form method="post" action="" class="d-lg-inline-flex align-items-center navbar-nav">
                <button class="btn btn-primary py-2 px-4 ms-3" type="submit" name="logout">Çıkış Yap</button>
            </form>
        </div>
    </div>
</nav>
<!-- Navbar End -->

<!-- Header Start -->
<div class="container-fluid hero-header bg-light py-5 mb-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <section class="trading-dashboard">
                <h1 class="text-center" style="margin: 0 auto; font-size: 2.5rem;">
                    <?= htmlspecialchars($_SESSION['kullanici_ad']) ?> <?= htmlspecialchars($_SESSION['kullanici_soyad']) ?>
                </h1>
            </section>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Profile Panel Start -->
<div class="container">
    <div class="profile-container">
        <h2>Profil</h2>
        <?php if (!empty($message)): ?>
            <div class="alert alert-info" role="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form class="profile-form" method="POST" action="">
            <div class="form-group">
                <label>Meta ID</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($meta_id_db) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Ad</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($_SESSION['kullanici_ad']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Soyad</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($_SESSION['kullanici_soyad']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>E-posta</label>
                <input type="email" class="readonly" value="<?= htmlspecialchars($_SESSION['kullanici_email']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Telefon</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($_SESSION['kullanici_phone']) ?>" readonly>
            </div>
            <h3 style="margin-top:20px;">Sistemde Kayıtlı Finansal Bilgiler</h3>
            <div class="form-group">
                <label>Kayıtlı Banka Adı</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($bank_name_db ?: 'Kayıtlı değil') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Kayıtlı Banka IBAN</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($iban_db ?: 'Kayıtlı değil') ?>" readonly>
            </div>
            <div class="form-group">
                <label>Kayıtlı USDT-TRC20 Adresi</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($trc20_db ?: 'Kayıtlı değil') ?>" readonly>
            </div>
            <h3>Finansal Bilgiler (Ödeme Talepleri İçin)</h3>
            <div class="form-group">
                <label>Hesap Türü</label>
                <select name="account_type" id="accountType" class="form-control" style="background-color: #fff;" required>
                    <option value="">Seçiniz</option>
                    <option value="bank">Banka Hesabı</option>
                    <option value="crypto">Kripto Cüzdan</option>
                </select>
            </div>
            <div id="bankFields" style="display:none;">
                <div class="form-group">
                    <label>Banka Adı</label>
                    <select name="bank_name" class="form-control"style="background-color: #fff;">
                        <option value="">Banka Seçiniz</option>
                        <option value="Akbank"             <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Akbank') ? 'selected' : '' ?>>Akbank</option>
                        <option value="Albaraka Türk"      <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Albaraka Türk') ? 'selected' : '' ?>>Albaraka Türk</option>
                        <option value="Alternatif Bank"    <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Alternatif Bank') ? 'selected' : '' ?>>Alternatif Bank</option>
                        <option value="Anadolu Bank"       <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Anadolu Bank') ? 'selected' : '' ?>>Anadolu Bank</option>
                        <option value="Burgan Bank"        <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Burgan Bank') ? 'selected' : '' ?>>Burgan Bank</option>
                        <option value="DenizBank"          <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'DenizBank') ? 'selected' : '' ?>>DenizBank</option>
                        <option value="Fibabanka"          <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Fibabanka') ? 'selected' : '' ?>>Fibabanka</option>
                        <option value="Garanti BBVA"       <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Garanti BBVA') ? 'selected' : '' ?>>Garanti BBVA</option>
                        <option value="Halkbank"           <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Halkbank') ? 'selected' : '' ?>>Halkbank</option>
                        <option value="ICBC Turkey"        <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'ICBC Turkey') ? 'selected' : '' ?>>ICBC Turkey</option>
                        <option value="ING Bank"           <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'ING Bank') ? 'selected' : '' ?>>ING Bank</option>
                        <option value="Kuveyt Türk"        <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Kuveyt Türk') ? 'selected' : '' ?>>Kuveyt Türk</option>
                        <option value="Odeabank"           <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Odeabank') ? 'selected' : '' ?>>Odeabank</option>
                        <option value="QNB Finansbank"     <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'QNB Finansbank') ? 'selected' : '' ?>>QNB Finansbank</option>
                        <option value="Şekerbank"          <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Şekerbank') ? 'selected' : '' ?>>Şekerbank</option>
                        <option value="TEB"                <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'TEB') ? 'selected' : '' ?>>TEB</option>
                        <option value="Türkiye İş Bankası" <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Türkiye İş Bankası') ? 'selected' : '' ?>>Türkiye İş Bankası</option>
                        <option value="VakıfBank"          <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'VakıfBank') ? 'selected' : '' ?>>VakıfBank</option>
                        <option value="Yapı Kredi"         <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Yapı Kredi') ? 'selected' : '' ?>>Yapı Kredi</option>
                        <option value="Ziraat Bankası"     <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Ziraat Bankası') ? 'selected' : '' ?>>Ziraat Bankası</option>
                        <option value="Ziraat Katılım"     <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Ziraat Katılım') ? 'selected' : '' ?>>Ziraat Katılım</option>
                        <option value="Vakıf Katılım"      <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Vakıf Katılım') ? 'selected' : '' ?>>Vakıf Katılım</option>
                        <option value="Emlak Katılım"      <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Emlak Katılım') ? 'selected' : '' ?>>Emlak Katılım</option>
                        <option value="Diğer"              <?= (isset($_POST['bank_name']) && $_POST['bank_name'] === 'Diğer') ? 'selected' : '' ?>>Diğer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>IBAN</label>
                    <input type="text" name="iban" class="form-control" placeholder="TR00 0000 0000 0000 0000 0000 00">
                </div>
            </div>
            <div id="cryptoFields" style="display:none;">
                <div class="form-group">
                    <label>USDT-TRC20 Adresi</label>
                    <input type="text" name="usdt_trc20" class="form-control">
                </div>
            </div>
            <button class="btn btn-primary mt-3 px-5" type="submit">KAYDET</button>
        </form>
    </div>
</div>
<!-- Profile Panel End -->

<script>
document.getElementById('accountType').addEventListener('change', function () {
    let bankFields = document.getElementById('bankFields');
    let cryptoFields = document.getElementById('cryptoFields');
    bankFields.style.display = (this.value === 'bank') ? 'block' : 'none';
    cryptoFields.style.display = (this.value === 'crypto') ? 'block' : 'none';
});
</script>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/counterup/counterup.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
