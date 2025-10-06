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
</style>
<style>
    .panel { display: none; padding: 20px; border: 0px solid #ccc; margin-top: 10px; }
    .active { display: block; }
    .div { margin-right: 10px; padding: 8px 12px; cursor: pointer; background-color: #3498db; color: white; border: none; border-radius: 4px; }
  </style>
  
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit;
}?>
<?php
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
                <h1><?= htmlspecialchars($_SESSION['kullanici_ad']) ?> <?= htmlspecialchars($_SESSION['kullanici_soyad']) ?></h1>
    </section>
        </div>
    </div>
    <!-- Trading Dashboard -->
<div id="home" class="panel active">
<div class="container-fluid hero-header bg-light py-5 mb-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
            <section class="trading-dashboard">
                <h2>Yatırım Panelimize Hoş Geldiniz</h2>
    <p>Platformumuzun avantajlarını keşfedin ve yatırım potansiyelinizi en üst düzeye çıkarın!</p>
    </section>
        </div>
        </div>
        </div>
    <div class="features">
        <div class="card">
            <img src="img/1.jpg" alt="">
            <h3>Anında Yatırma ve Çekim</h3>
            <p>Hızlı işlem ile beklemeden yatırım yapın.</p>
        </div>
        <div class="card">
            <img src="img/2.jpg" alt="">
            <h3>Bitcoin & Ethereum ile Ödeme</h3>
            <p>Güvenli ve kolay kripto para ödemeleri.</p>
        </div>
        <div class="card">
            <img src="img/3.jpg" alt="">
            <h3>Komisyonsuz İşlem</h3>
            <p>Ekstra ücret olmadan yatırım yapın.</p>
        </div>
    </div>
    <div class="bonus">
        <img src="img/4.jpg" alt="">
        <div>
            <h2>Özel Bonus Fırsatları</h2>
            <ul>
                <li><strong>%20 İlk Yatırım Bonusu:</strong> İlk yatırımınıza ekstra destek. (Çekilemez)</li>
                <li><strong>%10 Referans Bonusu:</strong> Arkadaşınızı davet edin, birlikte kazanın. (Çekilemez)</li>
                <li><strong>IB Bonusu:</strong> 5 Arkadaşınızı davet edin, 1$ Lot İadesi kazanın. (Çekilebilir)</li>
            </ul>
        </div>
    </div>
</div>

<!-- Profile Form -->
<!-- Dosya Yükleme Alanı -->



    <!-- Header End -->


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