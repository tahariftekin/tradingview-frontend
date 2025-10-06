<!DOCTYPE html>
<html lang="en">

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
        .cekim-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
        }

        .cekim-container h2 {
            text-align: center;
            color: var(--primary-color, #0d1b4c);
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: 500;
            margin-top: 10px;
        }

        .position-absolute {
            top: 50%;
            right: 10px;
            transform: translateY(25%);
            color: #999;
        }
    </style>
</head>

<body>
<?php
session_start();
include "dp.php"; // Database connection file

// Session check
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: signup.php");
    exit;
}

$user_id = $_SESSION['kullanici_id'];

// Kullanıcının kendi banka ve kripto bilgilerini ve not2'yi çek
$user_sql = "SELECT bank_name, bank_iban, trc20, not2 FROM kullanicilar WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_info = $user_result->fetch_assoc();
$user_stmt->close();

// Evrak kontrolü
$evrak_metni = "1. Evrak Kimlik Ön Yüz, 2. Evrak Kimlik Arka Yüz, 3. Evrak Adres Bilgisi";
if (stripos($user_info['not2'] ?? '', $evrak_metni) === false) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
    Swal.fire({
      icon: 'warning',
      title: 'Eksik Evrak!',
      text: 'Çekim talebi oluşturabilmek için önce dosyalarınızı yüklemelisiniz.',
      confirmButtonText: 'Dosya Yükle',
      allowOutsideClick: false,
      allowEscapeKey: false,
      allowEnterKey: false
    }).then(function(result) {
      if (result.isConfirmed) {
        window.location.href = 'upload.php';
      }
    });
    </script>
    ";
    exit;
}

// Logout handling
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

// Success message
if (isset($_SESSION['form_success'])) {
    // Kullanıcının danışmanını tekrar çek
    $danisman = '';
    $danisman_stmt = $conn->prepare("SELECT danisman FROM kullanicilar WHERE id = ?");
    $danisman_stmt->bind_param("i", $user_id);
    $danisman_stmt->execute();
    $danisman_stmt->bind_result($danisman);
    $danisman_stmt->fetch();
    $danisman_stmt->close();

    // Danışman adını düzenle: alt tireleri boşluk yap, tüm harfleri büyük yap
    $danisman_goster = strtoupper(str_replace('_', ' ', $danisman));

    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
    Swal.fire({
      icon: 'success',
      title: 'Çekim Talebi Oluşturuldu!',
      html: 'Çekim talebiniz oluşturulmuştur.<br><b>Danışmanınız: " . htmlspecialchars($danisman_goster) . "</b><br>Lütfen danışmanınızla iletişime geçin.',
      confirmButtonText: 'Tamam'
    });
    </script>
    ";
    unset($_SESSION['form_success']);
}

// Form submission handling
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {
    $raw_tutar = $_POST['tutar'];
    $tutar = preg_replace('/[^0-9.]/', '', $raw_tutar);
    $note = $_POST['note'];
    $withdraw_type = $_POST['withdraw_type'];

    // Kullanıcının meta_id'sini çek
    $meta_id = '';
    $meta_stmt = $conn->prepare("SELECT meta_id FROM kullanicilar WHERE id = ?");
    $meta_stmt->bind_param("i", $user_id);
    $meta_stmt->execute();
    $meta_stmt->bind_result($meta_id);
    $meta_stmt->fetch();
    $meta_stmt->close();

    // Kullanıcı banka/kripto bilgileri
    $banka_adi = $user_info['bank_name'] ?? '';
    $iban = $user_info['bank_iban'] ?? '';
    $trc20 = $user_info['trc20'] ?? '';

    // Çekim bilgisi formatı
    $cekim_bilgisi = "Type = $withdraw_type, Amount = $tutar, ";
    if ($withdraw_type == "bank") {
        $cekim_bilgisi .= "Bank Name = $banka_adi, IBAN = $iban, ";
    } elseif ($withdraw_type == "crypto") {
        $cekim_bilgisi .= "TRC20 = $trc20, ";
    }
    $cekim_bilgisi .= "Note = $note";

    // Veritabanına ekle (cekimler tablosu)
    $stmt = $conn->prepare("INSERT INTO cekimler (kullanici_id, meta_id, cekim_bilgisi) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $meta_id, $cekim_bilgisi);

    if ($stmt->execute()) {
        // Onaylar tablosuna da ekle
        $onay_turu = 'Çekim Talebi';
        $onay_durumu = 'bekliyor';
        // Kullanıcının danışman bilgisini çek
        $danisman = '';
        $danisman_stmt = $conn->prepare("SELECT danisman FROM kullanicilar WHERE id = ?");
        $danisman_stmt->bind_param("i", $user_id);
        $danisman_stmt->execute();
        $danisman_stmt->bind_result($danisman);
        $danisman_stmt->fetch();
        $danisman_stmt->close();

        // hesap_turu: banka ise iban, kripto ise trc20
        $hesap_turu = ($withdraw_type == "bank") ? $iban : (($withdraw_type == "crypto") ? $trc20 : '');

        // Ad Soyad
        $ad_soyad = ($_SESSION['kullanici_ad'] ?? '') . ' ' . ($_SESSION['kullanici_soyad'] ?? '');

        $onay_stmt = $conn->prepare("INSERT INTO onaylar (otutar, onay_aciklamasi, onay_turu, danismani, onay_durumu, hesap_turu, ad_soyad, meta_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $onay_stmt->bind_param("ssssssss", $tutar, $note, $onay_turu, $danisman, $onay_durumu, $hesap_turu, $ad_soyad, $meta_id);
        $onay_stmt->execute();
        $onay_stmt->close();

        $_SESSION['form_success'] = true;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "<script>alert('Hata: {$stmt->error}');</script>";
    }
    $stmt->close();
}
?>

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
    <a type="submit"  class="btn btn-primary py-2 px-4 ms-3" style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="login.php">Ana Sayfa</a>
        <a type="submit"  class="btn btn-primary py-2 px-4 ms-3" style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="profile.php">Profil</a>
        <a type="submit"  class="btn btn-primary py-2 px-4 ms-3"style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="upload.php">Dosya Yükle</a>
        <div class="nav-item dropdown">
            <button type="submit" class="btn btn-primary py-2 px-4 ms-3" data-bs-toggle="dropdown"style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;">Talep</button>
            <div class="dropdown-menu shadow-sm m-0">
                <a type="submit" class="btn btn-primary dropdown-item"style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="yatirim_talebi.php">Yatırım Talebi</a>
                <a type="submit" class="btn btn-primary dropdown-item"style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;" href="cekim_talebi.php">Çekim Talebi</a>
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

<!-- Çekim Formu -->
<div class="container">
    <div class="cekim-container">
        <h2>Çekim Talebi</h2>
        <form action="cekim_talebi.php" method="POST" id="cekimForm">
            <div class="form-group position-relative">
                <label>Tutar</label>
                <input type="text" name="tutar" id="tutar" class="form-control tutar-input" placeholder="250" required pattern="^\d+(\.\d{1,2})?$">
                <span class="position-absolute">$</span>
            </div>

            <div class="form-group">
                <label>Açıklama</label>
                <textarea name="note" class="form-control" rows="3" placeholder="Açıklama"></textarea>
            </div>

            <div class="form-group">
                <label>Çekim Türü</label>
                <select name="withdraw_type" id="withdraw_type" class="form-control" required>
                    <option value="">Seçiniz</option>
                    <option value="bank">Banka</option>
                    <option value="crypto">Kripto</option>
                </select>
            </div>

            <!-- Banka Alanları -->
            <div id="banka_fields" style="display:none;">
                <div class="form-group">
                    <label>Banka Adı</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user_info['bank_name'] ?? '') ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Banka IBAN</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user_info['bank_iban'] ?? '') ?>" readonly>
                </div>
            </div>
            <!-- Kripto Alanları -->
            <div id="crypto_fields" style="display:none;">
                <div class="form-group">
                    <label>TRC20 Adresi</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user_info['trc20'] ?? '') ?>" readonly>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" name="submit" id="submitBtn" class="btn btn-primary mt-3 px-5">Gönder</button>
            </div>
        </form>
    </div>
</div>
<!-- Çekim Formu Sonu -->

<script>
document.getElementById('withdraw_type').addEventListener('change', function() {
    var bankaFields = document.getElementById('banka_fields');
    var cryptoFields = document.getElementById('crypto_fields');
    var bankaAd = "<?= trim($user_info['bank_name'] ?? '') ?>";
    var bankaIban = "<?= trim($user_info['bank_iban'] ?? '') ?>";
    var trc20 = "<?= trim($user_info['trc20'] ?? '') ?>";

    if (this.value === 'bank') {
        bankaFields.style.display = 'block';
        cryptoFields.style.display = 'none';
        if (!bankaAd || !bankaIban) {
            Swal.fire({
                icon: 'warning',
                title: 'Banka Bilgisi Eksik!',
                text: 'Çekim işlemi için önce profil sayfanızdan banka bilgilerinizi ekleyin.',
                confirmButtonText: 'Profilime Git'
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = 'profile.php';
                }
            });
        }
    } else if (this.value === 'crypto') {
        bankaFields.style.display = 'none';
        cryptoFields.style.display = 'block';
        if (!trc20) {
            Swal.fire({
                icon: 'warning',
                title: 'Kripto Adresi Eksik!',
                text: 'Çekim işlemi için önce profil sayfanızdan TRC20 adresinizi ekleyin.',
                confirmButtonText: 'Profilime Git'
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = 'profile.php';
                }
            });
        }
    } else {
        bankaFields.style.display = 'none';
        cryptoFields.style.display = 'none';
    }
});

// Sadece rakam ve nokta girilsin
document.getElementById('tutar').addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9.]/g, '');
});
</script>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/counterup/counterup.min.js"></script>
<script src="js/main.js"></script>
<!-- SweetAlert2 CDN (en üstte ekli olmalı) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>