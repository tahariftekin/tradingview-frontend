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

        .upload-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
        }

        .upload-container h2 {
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

        .form-control {
            border-radius: 6px;
            border: 1px solid #d1d5db;
        }

        .navbar,
        .navbar-brand h2 {
            color: #0d1b4c !important;
        }
    </style>
</head>

<body>
    <?php
session_start();

// Oturum kontrolü
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit;
}

// Veritabanı bağlantısı (mysqli ile)
$conn = new mysqli("127.0.0.1", "bg_user", "YeniSifre123!", "birikimglobal");

// Kullanıcının meta_id'sini çek
$user_id = $_SESSION['kullanici_id'];
$meta_id = '';
$stmt = $conn->prepare("SELECT meta_id FROM kullanicilar WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($meta_id);
$stmt->fetch();
$stmt->close();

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

// ✅ PRG: Yükleme sonrası mesaj gösterimi (SweetAlert ile)
if (isset($_SESSION['upload_success'])) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
    Swal.fire({
      icon: 'success',
      title: 'Dosyalar başarıyla yüklendi!',
      html: '" . implode('<br>', array_map(function($field, $file) {
        return '<b>' . htmlspecialchars($field) . ':</b> ' . htmlspecialchars($file);
      }, array_keys($_SESSION['upload_success']), $_SESSION['upload_success'])) . "',
      confirmButtonText: 'Tamam',
      allowOutsideClick: false,
      allowEscapeKey: false,
      allowEnterKey: false
    });
    </script>
    ";
    unset($_SESSION['upload_success']);
}

// Dosya yükleme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['logout'])) {
    // Artık user_id yerine meta_id kullanılıyor
    $uploadDir = "uploads/" . $meta_id . "/Yüklemeler/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fields = ['dosya1', 'dosya2', 'dosya3'];
    $uploadedFiles = [];

    foreach ($fields as $field) {
        if (!empty($_FILES[$field]['name'])) {
            $fileName = basename($_FILES[$field]['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES[$field]['tmp_name'], $targetPath)) {
                $uploadedFiles[$field] = $fileName;
            }
        }
    }

    // Başarılı yükleme sonrası not2 güncelle
    if (!empty($uploadedFiles)) {
        $not2 = "1. Evrak Kimlik Ön Yüz, 2. Evrak Kimlik Arka Yüz, 3. Evrak Adres Bilgisi";
        $stmt2 = $conn->prepare("UPDATE kullanicilar SET not2 = ? WHERE id = ?");
        $stmt2->bind_param("si", $not2, $user_id);
        $stmt2->execute();
        $stmt2->close();

        $_SESSION['upload_success'] = $uploadedFiles;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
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
                <a type="submit" class="btn btn-primary py-2 px-4 ms-3"
                    style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;"
                    href="login.php">Ana Sayfa</a>
                <a type="submit" class="btn btn-primary py-2 px-4 ms-3"
                    style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;"
                    href="profile.php">Profil</a>
                <a type="submit" class="btn btn-primary py-2 px-4 ms-3"
                    style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;"
                    href="upload.php">Dosya Yükle</a>
                <div class="nav-item dropdown">
                    <button type="submit" class="btn btn-primary py-2 px-4 ms-3" data-bs-toggle="dropdown"
                        style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;">Talep</button>
                    <div class="dropdown-menu shadow-sm m-0">
                        <a type="submit" class="btn btn-primary dropdown-item"
                            style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;"
                            href="yatirim_talebi.php">Yatırım Talebi</a>
                        <a type="submit" class="btn btn-primary dropdown-item"
                            style="background-color: #fff; color: #007BFF; border: none; padding: 10px 20px; font-weight: bold;"
                            href="cekim_talebi.php">Çekim Talebi</a>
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


    <!-- Upload Panel Start -->
    <div class="container">
        <div class="upload-container">
            <h2>Dosya Yükleme</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Kimlik Kartı Ön Yüzü</label>
                    <input type="file" name="dosya1" class="form-control" required style="background-color: #fff;">
                </div>
                <div class="form-group">
                    <label>Kimlik Kartı Arka Yüzü</label>
                    <input type="file" name="dosya2" class="form-control" required style="background-color: #fff;">
                </div>
                <div class="form-group">
                    <label>Adres Belgesi (Fatura vb.)</label>
                    <input type="file" name="dosya3" class="form-control" required style="background-color: #fff;">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary mt-3 px-5">Yükle</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Upload Panel End -->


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