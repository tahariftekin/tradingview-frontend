<?php
session_start();
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
include 'dp.php';

// PDO bağlantısı yoksa oluştur
if (!isset($pdo) || !$pdo) {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=birikimglobal;charset=utf8mb4",
	"bg_user",
	"YeniSifre123!",
	[
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
	]
	);
}

// Danışman girişi kontrolü
if (!isset($_SESSION['danisman_id'])) {
    header("Location: signup.php");
    exit;
}

// Danışman bilgilerini çek
$danisman_id = $_SESSION['danisman_id'];
$danismanQuery = $pdo->prepare("SELECT * FROM danismanlar WHERE id = ?");
$danismanQuery->execute([$danisman_id]);
$danisman = $danismanQuery->fetch(PDO::FETCH_ASSOC);

// Bu danışmana bağlı kullanıcıları çek
$kullanicilarQuery = $pdo->prepare("SELECT * FROM kullanicilar WHERE danisman = ?");
$kullanicilarQuery->execute([$danisman['kullanici_adi']]);
$kullanicilar = $kullanicilarQuery->fetchAll(PDO::FETCH_ASSOC);

// Kullanıcıların yatırımları ve çekimleri ile ilgili onaylar tablosunu çek
$onaylarQuery = $pdo->prepare("SELECT * FROM onaylar WHERE meta_id IN (SELECT meta_id FROM kullanicilar WHERE danisman = ?)");
$onaylarQuery->execute([$danisman['kullanici_adi']]);
$onaylar = $onaylarQuery->fetchAll(PDO::FETCH_ASSOC);

// Kullanıcıların yatırımı var mı ve onay durumu için aktiflik kontrolü
function getYatirimDurumu($meta_id, $onaylar) {
    $aktif = false;
    $yatirilan = 0;
    $cekilen = 0;
    foreach ($onaylar as $o) {
        if ($o['meta_id'] == $meta_id && $o['onay_durumu'] == 'onaylandi') {
            $aktif = true;
            if (isset($o['onay_turu']) && $o['onay_turu'] == 'Yatırım Talebi') {
                $yatirilan += is_numeric($o['otutar']) ? $o['otutar'] : 0;
            }
            if (isset($o['onay_turu']) && $o['onay_turu'] == 'Çekim Talebi') {
                $cekilen += is_numeric($o['otutar']) ? $o['otutar'] : 0;
            }
        }
    }
    return [
        'aktif' => $aktif,
        'yatirilan_tutar' => $aktif ? $yatirilan : '-',
        'cekilen_tutar' => $aktif ? $cekilen : '-'
    ];
}

// Bekleyen talepleri saymak için fonksiyon
function getBekleyenTalepler($meta_id, $onaylar) {
    $count = 0;
    foreach ($onaylar as $o) {
        if ($o['meta_id'] == $meta_id && $o['onay_durumu'] == 'bekliyor') {
            $count++;
        }
    }
    return $count;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link rel="icon" href="img/icon-1.png" type="image/png" width="80px">
    <title>Danışman Paneli</title>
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
    .trading-dashboard {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
    font-family: Arial, sans-serif;
    text-align: center;
}

.trading-dashboard h1 {
    color: #0d1b4c;
}

.trading-dashboard p {
    color: #555;
}

.features {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}

.card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    padding: 15px;
    width: 300px;
    text-align: center;
}

.card img {
    max-width: 100%;
    border-radius: 8px;
}

.card h3 {
    margin: 10px 0;
    color: #0d1b4c;
}

.bonus {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    margin-top: 40px;
    gap: 20px;
    text-align: left;
}

.bonus img {
    max-width: 300px;
    border-radius: 8px;
}

.bonus-text {
    max-width: 700px;
}

.bonus-text h2 {
    color: #0d1b4c;
}

.bonus-text ul {
    list-style: none;
    padding: 0;
}

.bonus-text li {
    margin-bottom: 8px;
}
/* Profile */
.profile-section {
    max-width: 600px;
    margin: auto;
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

.profile-form h2 {
    margin-bottom: 5px;
}

.profile-form h3 {
    margin-top: 20px;
}

.profile-form label {
    display: block;
    margin: 15px 0 5px;
    color: #333;
    font-size: 14px;
}

.profile-form input,
.profile-form select {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border-radius: 5px;
    border: 1px solid #ccc;
    outline: none;
}

.profile-form input:focus,
.profile-form select:focus {
    border-color: #0d1b4c;
}

.save-btn {
    display: block;
    margin-top: 20px;
    padding: 10px 25px;
    background: #0d1b4c;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.save-btn:hover {
    background: #122d7a;
}
.btn.btn-primary {
    color: #FFFFFF;
    background-color: #5037f2;
}
.scroll-table-wrapper {
        max-height: 400px;
        overflow-y: auto;
        margin-top: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.07);
        background: #fff;
    }
    .scroll-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    .scroll-table th, .scroll-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #eee;
        text-align: left;
        font-size: 15px;
    }
    .scroll-table th {
        background: #f5f7fa;
        position: sticky;
        top: 0;
        z-index: 2;
    }
    .scroll-table tr:hover {
        background: #f0f4ff;
    }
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
        <a href="admin_panel.php" class="navbar-brand d-flex align-items-center">
            <h2 class="m-0 text-primary"><img class="img-fluid me-2" src="img/icon-1.png" alt=""
                    style="width: 80px;">Birikim Finans</h2>
        </a>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="d-lg-inline-flex align-items-center navbar-nav ms-auto py-4 py-lg-0">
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
                <h1><?= htmlspecialchars($danisman['ad']) ?> <?= htmlspecialchars($danisman['soyad']) ?> <span style="font-size:16px;color:#888;">(Advisor)</span></h1>
                <p style="margin-bottom:0;"><b>Username:</b> <?= htmlspecialchars($danisman['kullanici_adi']) ?></p>
                <!-- Danışmanın e-postası yok, bu satırı kaldırdık -->
            </section>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Users Table Start -->
<div class="container">
    <h3 style="margin-top:30px;">Users Assigned to This Advisor</h3>
    <div class="scroll-table-wrapper">
        <table class="scroll-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Meta ID</th>
                    <th>Name</th>
                    <th>Surname</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Tag</th>
                    <th>Password</th>
                    <th>Durum</th>
                    <th>Yatırılan Tutar</th>
                    <th>Çekilen Tutar</th>
                    <th>Bekleyen Talepler</th> <!-- yeni sütun -->
                </tr>
            </thead>
            <tbody>
            <?php if (count($kullanicilar) > 0): ?>
                <?php foreach ($kullanicilar as $i => $k): ?>
                <?php $yatirim = getYatirimDurumu($k['meta_id'], $onaylar); ?>
                <?php $bekleyen = getBekleyenTalepler($k['meta_id'], $onaylar); ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= htmlspecialchars($k['meta_id']) ?></td>
                    <td><?= htmlspecialchars($k['name']) ?></td>
                    <td><?= htmlspecialchars($k['surname']) ?></td>
                    <td><?= htmlspecialchars($k['email']) ?></td>
                    <td><?= htmlspecialchars($k['phone']) ?></td>
                    <td><?= htmlspecialchars($k['tag']) ?></td>
                    <td><?= htmlspecialchars($k['pass']) ?></td>
                    <td>
                        <?php if ($yatirim['aktif']): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Bakiyesiz</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($yatirim['yatirilan_tutar']) ?></td>
                    <td><?= htmlspecialchars($yatirim['cekilen_tutar']) ?></td>
                    <td><?= $bekleyen ?></td> <!-- yeni sütun -->
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="12" style="text-align:center;color:#888;">No users assigned to this advisor.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Users Table End -->


    <!-- About Start -->
    
    <!-- About End -->


    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script>
    function showPanel(panelId) {
      const panels = document.querySelectorAll('.panel');
      panels.forEach(p => p.classList.remove('active'));
      document.getElementById(panelId).classList.add('active');
    }
  </script>

</body>

</html>
