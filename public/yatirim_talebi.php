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
        .yatirim-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
        }

        .yatirim-container h2 {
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
    header("Location: yatirim_talebi.php");
    exit;
}

$user_id = $_SESSION['kullanici_id'];

// Kullanıcının meta_id'sini çek
$meta_id = '';
$meta_stmt = $conn->prepare("SELECT meta_id FROM kullanicilar WHERE id = ?");
$meta_stmt->bind_param("i", $user_id);
$meta_stmt->execute();
$meta_stmt->bind_result($meta_id);
$meta_stmt->fetch();
$meta_stmt->close();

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
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
    Swal.fire({
      icon: 'success',
      title: 'Investment Request Submitted!',
      text: 'Your investment request has been created successfully.',
      confirmButtonText: 'OK',
      allowOutsideClick: false,
      allowEscapeKey: false,
      allowEnterKey: false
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
    $trans_type = $_POST['trans_type'];

    $ad = $_SESSION['kullanici_ad'];
    $soyad = $_SESSION['kullanici_soyad'];
    $bugun = date("d-m-Y-H-i");

    $dekont = null;
    if (!empty($_FILES['dekont']['name'])) {
        // Artık meta_id kullanılıyor
        $target_dir = "Uploads/" . $meta_id . "/Dekontlar/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $dosya_adi = $ad . "_" . $soyad . "_" . $meta_id . "_" . $bugun . "_" . basename($_FILES["dekont"]["name"]);
        $target_file = $target_dir . $dosya_adi;

        if (move_uploaded_file($_FILES["dekont"]["tmp_name"], $target_file)) {
            $dekont = $dosya_adi;
        } else {
            echo "<script>alert('File upload failed!');</script>";
            exit;
        }
    }

    $banka_id = isset($_POST['banka_id']) ? intval($_POST['banka_id']) : null;
    $banka_adi = '';
    $banka_iban = '';
    if ($banka_id) {
        $banka_stmt = $conn->prepare("SELECT mng_hesap_adi, mng_hesap_iban FROM hesaplar WHERE id = ?");
        $banka_stmt->bind_param("i", $banka_id);
        $banka_stmt->execute();
        $banka_stmt->bind_result($banka_adi, $banka_iban);
        $banka_stmt->fetch();
        $banka_stmt->close();
    }

    $yatirim_bilgisi = "Type = $trans_type, Amount = $tutar, Receipt Name = $dekont, Note = $note";
    if ($banka_adi && $banka_iban) {
        $yatirim_bilgisi .= ", Banka Adı = $banka_adi, IBAN = $banka_iban";
    }

    // Kullanıcının danışman bilgisini çek
    $danisman = '';
    $danisman_stmt = $conn->prepare("SELECT danisman FROM kullanicilar WHERE id = ?");
    $danisman_stmt->bind_param("i", $user_id);
    $danisman_stmt->execute();
    $danisman_stmt->bind_result($danisman);
    $danisman_stmt->fetch();
    $danisman_stmt->close();

    // Yatırım talebini yatirimlar tablosuna ekle
    $stmt = $conn->prepare("INSERT INTO yatirimlar (ad, soyad, meta_id, kullanici_id, yatirim_bilgisi) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $ad, $soyad, $meta_id, $user_id, $yatirim_bilgisi);

    if ($stmt->execute()) {
        // Onaylar tablosuna da ekle
        $onay_turu = 'Yatırım Talebi';
        $onay_durumu = 'bekliyor';
        // Banka veya kripto adresini hesap_turu'na yaz
        if ($trans_type === 'bank') {
            $hesap_turu = $banka_iban;
        } elseif ($trans_type === 'crypto') {
            $hesap_turu = $crypto['mng_trc20'] ?? '';
        } else {
            $hesap_turu = '';
        }
        // Oturumdan ad, soyad ve meta_id alınıyor
        $ad_soyad = $_SESSION['kullanici_ad'] . ' ' . $_SESSION['kullanici_soyad'];
        $meta_id_onay = $meta_id;

        $onay_stmt = $conn->prepare("INSERT INTO onaylar (ad_soyad, meta_id, otutar, onay_aciklamasi, onay_turu, danismani, onay_durumu, hesap_turu) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $onay_stmt->bind_param("ssssssss", $ad_soyad, $meta_id_onay, $tutar, $note, $onay_turu, $danisman, $onay_durumu, $hesap_turu);
        $onay_stmt->execute();
        $onay_stmt->close();

        $_SESSION['form_success'] = true;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "<script>alert('Error: {$stmt->error}');</script>";
    }
    $stmt->close();
}

// Bank and crypto info (for display)
$banka_sql = "SELECT mng_hesap_iban, mng_hesap_adi 
              FROM hesaplar 
              WHERE mng_hesap_iban IS NOT NULL AND mng_hesap_iban != ''
              ORDER BY id DESC 
              LIMIT 1";
$banka_res = $conn->query($banka_sql);
$banka = $banka_res->fetch_assoc();

$crypto_sql = "SELECT mng_trc20 
               FROM hesaplar 
               WHERE mng_trc20 IS NOT NULL AND mng_trc20 != ''
               ORDER BY id DESC 
               LIMIT 1";
$crypto_res = $conn->query($crypto_sql);
$crypto = $crypto_res->fetch_assoc();

// Banka listesini çek
$bankalar = [];
$bankalar_sql = "SELECT id, mng_hesap_adi, mng_hesap_iban FROM hesaplar WHERE mng_hesap_iban IS NOT NULL AND mng_hesap_iban != ''";
$bankalar_res = $conn->query($bankalar_sql);
while ($row = $bankalar_res->fetch_assoc()) {
    $bankalar[] = $row;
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

<!-- Yatırım Formu -->
<div class="container">
    <div class="yatirim-container">
        <h2>Yatırım Talebi</h2>
        <form action="yatirim_talebi.php" method="POST" enctype="multipart/form-data" id="yatirimForm">
            <div class="form-group position-relative">
                <label>Tutar</label>
                <input type="text" name="tutar" id="tutar" class="form-control tutar-input" placeholder="0.00" required pattern="^\d+(\.\d{1,2})?$" disabled>
                <span class="position-absolute">₺</span>
            </div>

            <div class="form-group">
                <label>Açıklama</label>
                <textarea name="note" class="form-control" rows="3" placeholder="Açıklama" disabled></textarea>
            </div>

            <div class="form-group">
                <label>İşlem Türü</label>
                <select name="trans_type" id="trans_type" class="form-control" required disabled>
                    <option value="">Seçiniz</option>
                    <option value="bank">Banka</option>
                    <option value="crypto">Kripto</option>
                </select>
            </div>

            <!-- Banka Alanları -->
            <div id="banka_fields" style="display:none;">
                <div class="form-group">
                    <label>Banka Seç</label>
                    <button type="button" class="btn btn-outline-primary" id="bankaSecAcBtn" type="button" disabled>Banka Seç</button>
                    <input type="hidden" name="banka_id" id="banka_id">
                    <div id="secili_banka" style="margin-top:10px;display:none;">
                        <strong>Banka Adı:</strong> <span id="secili_banka_adi"></span><br>
                        <strong>IBAN:</strong> <span id="secili_banka_iban"></span>
                    </div>
                </div>
            </div>
            <!-- Kripto Alanları -->
            <div id="crypto_fields" style="display:none;">
                <div class="form-group">
                    <label>TRC20 Adresi</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($crypto['mng_trc20'] ?? '') ?>" readonly disabled>
                </div>
            </div>

            <div class="form-group">
                <label>Dekont Yükle</label><br>
                <input type="file" name="dekont" id="dekont" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png" disabled>
            </div>

            <div class="text-center">
                <button type="submit" name="submit" id="submitBtn" class="btn btn-primary mt-3 px-5" disabled>Gönder</button>
            </div>
        </form>
    </div>
</div>
<!-- Yatırım Formu Sonu -->

<!-- Banka Seç Modalı -->
<div class="modal fade" id="bankaSecModal" tabindex="-1" aria-labelledby="bankaSecModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bankaSecModalLabel">Banka Seç</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
      </div>
      <div class="modal-body">
        <select class="form-control" id="banka_select" name="banka_id_modal" disabled>
          <option value="">Banka Seçiniz</option>
          <?php foreach ($bankalar as $b): ?>
            <option value="<?= $b['id'] ?>" data-iban="<?= htmlspecialchars($b['mng_hesap_iban']) ?>" data-adi="<?= htmlspecialchars($b['mng_hesap_adi']) ?>">
              <?= htmlspecialchars($b['mng_hesap_adi']) ?> - <?= htmlspecialchars($b['mng_hesap_iban']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div id="banka_bilgi" style="margin-top:15px;display:none;">
          <strong>Banka Adı:</strong> <span id="banka_adi"></span><br>
          <strong>IBAN:</strong> <span id="banka_iban"></span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="bankaSecBtn" class="btn btn-primary" data-bs-dismiss="modal" disabled>Seç</button>
      </div>
    </div>
  </div>
</div>

<script>
// Tüm alanlar ve butonlar devre dışı, hiçbir işlem yapılmayacak
document.getElementById('tutar').disabled = true;
document.getElementById('dekont').disabled = true;
document.getElementById('trans_type').disabled = true;
document.getElementById('submitBtn').disabled = true;
document.getElementById('bankaSecAcBtn').disabled = true;
document.getElementById('banka_select').disabled = true;
document.getElementById('bankaSecBtn').disabled = true;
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
</body>

</html>