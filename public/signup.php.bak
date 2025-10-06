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
        select {
            appearance: none;
        }

        .input-error {
            border: 2px solid #dc3545 !important;
        }
        /* Login inputlarının ve formunun dikey ortalanması için */

    </style>
</head>



<body>
<?php
session_start();
include 'dp.php';

// PDO bağlantısı yoksa oluştur
if (!isset($pdo) || !$pdo) {
	require_once __DIR__ . '/dp.php'; //$pdo dp.php'den gelir
}

$login_error = null;

// LOGIN İŞLEMİ
// ...existing code...
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login-btn'])) {
    $meta_id_or_username = trim($_POST['account_number']);
    $sifre = $_POST['password2'];

    // Admin özel kontrolü
    if ($meta_id_or_username === "admin" && $sifre === "adminadminadmin") {
        $_SESSION['admin_login'] = true;
        header("Location: onay_panel.php");
        exit;
    }

    $metaCheck = $pdo->prepare("SELECT * FROM kullanicilar WHERE meta_id = ?");
    $metaCheck->execute([$meta_id_or_username]);
    $user = $metaCheck->fetch(PDO::FETCH_ASSOC);

    if ($user && $user['pass'] === $sifre) {
        $_SESSION['kullanici_id'] = $user['id'];
        $_SESSION['kullanici_ad'] = $user['name'];
        $_SESSION['kullanici_soyad'] = $user['surname'];
        $_SESSION['kullanici_email'] = $user['email'];
        $_SESSION['kullanici_phone'] = $user['phone'];
        header("Location: login.php");
        exit;
    } elseif ($user && $user['pass'] !== $sifre) {
        $login_error = "Wrong username or password!";
    } else {
        $danismanCheck = $pdo->prepare("SELECT * FROM danismanlar WHERE kullanici_adi = ?");
        $danismanCheck->execute([$meta_id_or_username]);
        $danisman = $danismanCheck->fetch(PDO::FETCH_ASSOC);

        if ($danisman && $danisman['sifre'] === $sifre) {
            $_SESSION['danisman_id'] = $danisman['id'];
            $_SESSION['danisman_kullanici_adi'] = $danisman['kullanici_adi'];
            $_SESSION['danisman_ad'] = $danisman['ad'];
            $_SESSION['danisman_soyad'] = $danisman['soyad'];
            header("Location: admin_panel.php");
            exit;
        } else {
            $login_error = "Wrong username or password!";
        }
    }
}
//

// SIGN UP (KAYIT) İŞLEMİ (PRG YÖNTEMİ)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup-btn'])) {
    // Ad ve soyadı büyük harfe, e-posta küçük harfe çevir
    $name = mb_strtoupper(trim($_POST['name']), 'UTF-8');
    $surname = mb_strtoupper(trim($_POST['surname']), 'UTF-8');
    $email = mb_strtolower(trim($_POST['email']), 'UTF-8');
    $pass = trim($_POST['c2password']);
    $country_code = trim($_POST['country_code']);
    $number = trim($_POST['numberr']);
    $danisman = trim($_POST['danisman']);

    if ($name == "" || $surname == "" || $email == "" || $pass == "" || $country_code == "" || $number == "" || $danisman == "") {
        $_SESSION['signup_error'] = "Please fill in all required fields!";
        header("Location: signup.php");
        exit;
    } else {
        // E-posta zaten var mı?
        $check = $pdo->prepare("SELECT id FROM kullanicilar WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch(PDO::FETCH_ASSOC)) {
            $_SESSION['signup_error'] = "This email address is already in use. Registration failed due to email duplication.";
            header("Location: signup.php");
            exit;
        } else {
            $sql_meta = "SELECT MAX(meta_id) AS max_meta FROM kullanicilar WHERE meta_id LIKE '25%'";
            $result_meta = $pdo->query($sql_meta);
            $row_meta = $result_meta->fetch(PDO::FETCH_ASSOC);
            $last_meta = $row_meta['max_meta'] ?? '25000';
            $meta_id = str_pad((int)$last_meta + 1, 5, '0', STR_PAD_LEFT);

            $phone = '+' . $country_code . $number;
            $tag = "Bakiyesiz";

            $sql = "INSERT INTO kullanicilar (meta_id, name, surname, email, pass, phone, danisman, tag) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$meta_id, $name, $surname, $email, $pass, $phone, $danisman, $tag]);

            $_SESSION['signup_success'] = true;
            header("Location: signup.php");
            exit;
        }
    }
}

// PRG: Kayıt sonrası veya hata sonrası mesajı göster
$signup_success = false;
$signup_error = null;
if (isset($_SESSION['signup_success'])) {
    $signup_success = true;
    unset($_SESSION['signup_success']);
}
if (isset($_SESSION['signup_error'])) {
    $signup_error = $_SESSION['signup_error'];
    unset($_SESSION['signup_error']);
}
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($signup_success): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Registration Completed!',
    text: 'Your registration has been created. Please check your email address.',
    confirmButtonText: 'OK',
    allowOutsideClick: false,
    allowEscapeKey: false,
    allowEnterKey: false
}).then(function(){ window.location.href = 'signup.php'; });
</script>
<?php elseif ($signup_error): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Registration Failed!',
    text: '<?= addslashes($signup_error) ?>',
    confirmButtonText: 'OK',
    allowOutsideClick: false,
    allowEscapeKey: false,
    allowEnterKey: false
});
</script>
<?php endif; ?>

<!-- Spinner Start -->
<div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-grow text-primary" role="status"></div>
</div>
<!-- Spinner End -->


<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0 px-4 px-lg-5">
    <a href="index.php" class="navbar-brand d-flex align-items-center">
        <h2 class="m-0 text-primary"><img class="img-fluid me-2" src="img/icon-1.png" alt=""
                style="width: 80px;">Birikim Finans</h2>
    </a>
    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="d-lg-inline-flex align-items-center navbar-nav ms-auto py-4 py-lg-0">
            <a href="index.php" class="nav-item nav-link">Home</a>
            <a href="about.php" class="nav-item nav-link">About</a>
            <a href="service.php" class="nav-item nav-link">Service</a>
            <a href="roadmap.php" class="nav-item nav-link">Roadmap</a>
            <a href="contact.php" class="nav-item nav-link">Contact</a>
            <a href="signup.php" class="nav-item nav-link active">Sign Up</a>
            <!-- Login Form (Separate) -->
            <!-- ...navbar kodunda login formu... -->
<form id="login-form" method="post" action="signup.php" class="d-lg-inline-flex align-items-center navbar-nav" style="gap: 8px; position:relative; height:100%;">
<div id="login-btn-wrapper" style="position:relative; overflow:hidden; width:120px; height:44px; transition:width 0.4s;">
    <button class="btn btn-primary py-2 px-4" type="button" id="show-login-fields" style="width:100%; height:100%; transition:opacity 0.4s; display:flex; align-items:center; justify-content:center;">
        Login
    </button>
    <div id="login-fields" style="position:absolute; top:0; left:0px; width:300px; height:44px; display:flex; align-items:center; gap:12px; opacity:0; pointer-events:none; transition:opacity 0.4s;">
        <input type="text" class="form-control<?php if ($login_error) echo ' input-error'; ?>" id="account_number" placeholder="Account Number" name="account_number" required style="width:160px;">
        <input type="password" class="form-control<?php if ($login_error) echo ' input-error'; ?>" id="password" placeholder="Password" name="password2" required oncopy="return false" oncut="return false" onpaste="return false" oncontextmenu="return false" style="width:160px;">
        <button class="btn btn-primary py-2 px-4 ms-1" type="submit" name="login-btn" style="height:38px;">Login</button>
    </div>
</div>
</form>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var showBtn = document.getElementById("show-login-fields");
    var fields = document.getElementById("login-fields");
    var wrapper = document.getElementById("login-btn-wrapper");
    var form = document.getElementById("login-form");
    var navbarItems = form.parentElement;

    showBtn.addEventListener("click", function(e) {
        e.preventDefault();
        wrapper.style.width = "440px";
        showBtn.style.opacity = "0";
        setTimeout(function() {
            fields.style.opacity = "1";
            fields.style.pointerEvents = "auto";
        }, 400);

        navbarItems.style.transition = "transform 0.4s";
        navbarItems.style.transform = "translateX(0px)";
    });

    document.addEventListener("click", function(e) {
        if (fields.style.opacity === "1" && !form.contains(e.target)) {
            fields.style.opacity = "0";
            fields.style.pointerEvents = "none";
            setTimeout(function() {
                wrapper.style.width = "120px";
                showBtn.style.opacity = "1";
            }, 400);

            navbarItems.style.transform = "";
        }
    });
});
</script>
            <?php if ($login_error): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var acc = document.getElementById('account_number');
    var pass = document.getElementById('password');
    if(acc) acc.classList.add('input-error');
    if(pass) pass.classList.add('input-error');
});
</script>
<?php endif; ?>
        </div>
    </div>
</nav>
<!-- Navbar End -->


<!-- Header Start -->
<div class="container-fluid hero-header bg-light py-5 mb-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 mb-3 animated slideInDown">Sign Up</h1>
                <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Sign Up</li>
                    </ol>
                </nav>
            </div>
            <div class="col-lg-6 animated fadeIn">
                <img class="img-fluid animated pulse infinite" style="animation-duration: 3s;" src="img/hero-2.png"
                    alt="">
            </div>
        </div>
    </div>
</div>
<!-- Header End -->

    
<!-- Contact Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="col-lg-6">
                <h1 class="display-6">Sign Up</h1>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-5-singup col-md-6 wow fadeInUp" data-wow-delay="0.1s" width="100%">
                <!-- Sign Up Form (Separate) -->
<form id="signup-form" action="signup.php" method="POST">
    <div class="row g-3">
        <div class="col-12">
            <div class="form-floating mb-2">
                <select name="Country" class="form-control-style" id="country" required disabled>
                    <option value="AF">Afghanistan</option>
                    <option value="AX">Aland Islands</option>
                    <option value="AL">Albania</option>
                    <option value="DZ">Algeria</option>
                    <option value="AS">American Samoa</option>
                    <option value="AD">Andorra</option>
                    <option value="AO">Angola</option>
                    <option value="AI">Anguilla</option>
                    <option value="AQ">Antarctica</option>
                    <option value="AG">Antigua And Barbuda</option>
                    <option value="AR">Argentina</option>
                    <option value="AM">Armenia</option>
                    <option value="AW">Aruba</option>
                    <option value="AU">Australia</option>
                    <option value="AT">Austria</option>
                    <option value="AZ">Azerbaijan</option>
                    <option value="BS">Bahamas</option>
                    <option value="BH">Bahrain</option>
                    <option value="BD">Bangladesh</option>
                    <option value="BB">Barbados</option>
                    <option value="BY">Belarus</option>
                    <option value="BE">Belgium</option>
                    <option value="BZ">Belize</option>
                    <option value="BJ">Benin</option>
                    <option value="BM">Bermuda</option>
                    <option value="BT">Bhutan</option>
                    <option value="BO">Bolivia</option>
                    <option value="BA">Bosnia And Herzegovina</option>
                    <option value="BW">Botswana</option>
                    <option value="BV">Bouvet Island</option>
                    <option value="BR">Brazil</option>
                    <option value="IO">British Indian Ocean Territory</option>
                    <option value="BN">Brunei Darussalam</option>
                    <option value="BG">Bulgaria</option>
                    <option value="BF">Burkina Faso</option>
                    <option value="BI">Burundi</option>
                    <option value="KH">Cambodia</option>
                    <option value="CM">Cameroon</option>
                    <option value="CA">Canada</option>
                    <option value="CV">Cape Verde</option>
                    <option value="KY">Cayman Islands</option>
                    <option value="CF">Central African Republic</option>
                    <option value="TD">Chad</option>
                    <option value="CL">Chile</option>
                    <option value="CN">China</option>
                    <option value="CX">Christmas Island</option>
                    <option value="CC">Cocos (Keeling) Islands</option>
                    <option value="CO">Colombia</option>
                    <option value="KM">Comoros</option>
                    <option value="CG">Congo</option>
                    <option value="CD">Congo, The Democratic Republic Of The</option>
                    <option value="CK">Cook Islands</option>
                    <option value="CR">Costa Rica</option>
                    <option value="CI">Cote D'Ivoire</option>
                    <option value="HR">Croatia</option>
                    <option value="CU">Cuba</option>
                    <option value="CY">Cyprus</option>
                    <option value="CZ">Czech Republic</option>
                    <option value="DK">Denmark</option>
                    <option value="DJ">Djibouti</option>
                    <option value="DM">Dominica</option>
                    <option value="DO">Dominican Republic</option>
                    <option value="EC">Ecuador</option>
                    <option value="EG">Egypt</option>
                    <option value="SV">El Salvador</option>
                    <option value="GQ">Equatorial Guinea</option>
                    <option value="ER">Eritrea</option>
                    <option value="EE">Estonia</option>
                    <option value="ET">Ethiopia</option>
                    <option value="FK">Falkland Islands (Malvinas)</option>
                    <option value="FO">Faroe Islands</option>
                    <option value="FJ">Fiji</option>
                    <option value="FI">Finland</option>
                    <option value="FR">France</option>
                    <option value="GF">French Guiana</option>
                    <option value="PF">French Polynesia</option>
                    <option value="TF">French Southern Territories</option>
                    <option value="GA">Gabon</option>
                    <option value="GM">Gambia</option>
                    <option value="GE">Georgia</option>
                    <option value="DE">Germany</option>
                    <option value="GH">Ghana</option>
                    <option value="GI">Gibraltar</option>
                    <option value="GR">Greece</option>
                    <option value="GL">Greenland</option>
                    <option value="GD">Grenada</option>
                    <option value="GP">Guadeloupe</option>
                    <option value="GU">Guam</option>
                    <option value="GT">Guatemala</option>
                    <option value="GG">Guernsey</option>
                    <option value="GN">Guinea</option>
                    <option value="GW">Guinea-Bissau</option>
                    <option value="GY">Guyana</option>
                    <option value="HT">Haiti</option>
                    <option value="HM">Heard Island And Mcdonald Islands</option>
                    <option value="VA">Holy See (Vatican City State)</option>
                    <option value="HN">Honduras</option>
                    <option value="HK">Hong Kong</option>
                    <option value="HU">Hungary</option>
                    <option value="IS">Iceland</option>
                    <option value="IN">India</option>
                    <option value="ID">Indonesia</option>
                    <option value="IR">Iran, Islamic Republic Of</option>
                    <option value="IQ">Iraq</option>
                    <option value="IE">Ireland</option>
                    <option value="IM">Isle Of Man</option>
                    <option value="IL">Israel</option>
                    <option value="IT">Italy</option>
                    <option value="JM">Jamaica</option>
                    <option value="JP">Japan</option>
                    <option value="JE">Jersey</option>
                    <option value="JO">Jordan</option>
                    <option value="KZ">Kazakhstan</option>
                    <option value="KE">Kenya</option>
                    <option value="KI">Kiribati</option>
                    <option value="KP">Korea, Democratic People'S Republic Of</option>
                    <option value="KR">Korea, Republic Of</option>
                    <option value="KW">Kuwait</option>
                    <option value="KG">Kyrgyzstan</option>
                    <option value="LA">Lao People'S Democratic Republic</option>
                    <option value="LV">Latvia</option>
                    <option value="LB">Lebanon</option>
                    <option value="LS">Lesotho</option>
                    <option value="LR">Liberia</option>
                    <option value="LY">Libyan Arab Jamahiriya</option>
                    <option value="LI">Liechtenstein</option>
                    <option value="LT">Lithuania</option>
                    <option value="LU">Luxembourg</option>
                    <option value="MO">Macao</option>
                    <option value="MK">Macedonia</option>
                    <option value="MG">Madagascar</option>
                    <option value="MW">Malawi</option>
                    <option value="MY">Malaysia</option>
                    <option value="MV">Maldives</option>
                    <option value="ML">Mali</option>
                    <option value="MT">Malta</option>
                    <option value="MH">Marshall Islands</option>
                    <option value="MQ">Martinique</option>
                    <option value="MR">Mauritania</option>
                    <option value="MU">Mauritius</option>
                    <option value="YT">Mayotte</option>
                    <option value="MX">Mexico</option>
                    <option value="FM">Micronesia, Federated States Of</option>
                    <option value="MD">Moldova, Republic Of</option>
                    <option value="MC">Monaco</option>
                    <option value="MN">Mongolia</option>
                    <option value="ME">Montenegro</option>
                    <option value="MS">Montserrat</option>
                    <option value="MA">Morocco</option>
                    <option value="MZ">Mozambique</option>
                    <option value="MM">Myanmar</option>
                    <option value="NA">Namibia</option>
                    <option value="NR">Nauru</option>
                    <option value="NP">Nepal</option>
                    <option value="NL">Netherlands</option>
                    <option value="AN">Netherlands Antilles</option>
                    <option value="NC">New Caledonia</option>
                    <option value="NZ">New Zealand</option>
                    <option value="NI">Nicaragua</option>
                    <option value="NE">Niger</option>
                    <option value="NG">Nigeria</option>
                    <option value="NU">Niue</option>
                    <option value="NF">Norfolk Island</option>
                    <option value="MP">Northern Mariana Islands</option>
                    <option value="NO">Norway</option>
                    <option value="OM">Oman</option>
                    <option value="PK">Pakistan</option>
                    <option value="PW">Palau</option>
                    <option value="PS">Palestinian Territory, Occupied</option>
                    <option value="PA">Panama</option>
                    <option value="PG">Papua New Guinea</option>
                    <option value="PY">Paraguay</option>
                    <option value="PE">Peru</option>
                    <option value="PH">Philippines</option>
                    <option value="PN">Pitcairn</option>
                    <option value="PL">Poland</option>
                    <option value="PT">Portugal</option>
                    <option value="PR">Puerto Rico</option>
                    <option value="QA">Qatar</option>
                    <option value="RE">Reunion</option>
                    <option value="RO">Romania</option>
                    <option value="RU">Russian Federation</option>
                    <option value="RW">Rwanda</option>
                    <option value="SH">Saint Helena</option>
                    <option value="KN">Saint Kitts And Nevis</option>
                    <option value="LC">Saint Lucia</option>
                    <option value="PM">Saint Pierre And Miquelon</option>
                    <option value="VC">Saint Vincent And The Grenadines</option>
                    <option value="WS">Samoa</option>
                    <option value="SM">San Marino</option>
                    <option value="ST">Sao Tome And Principe</option>
                    <option value="SA">Saudi Arabia</option>
                    <option value="SN">Senegal</option>
                    <option value="CS">Serbia</option>
                    <option value="SC">Seychelles</option>
                    <option value="SL">Sierra Leone</option>
                    <option value="SG">Singapore</option>
                    <option value="SK">Slovakia</option>
                    <option value="SI">Slovenia</option>
                    <option value="SB">Solomon Islands</option>
                    <option value="SO">Somalia</option>
                    <option value="ZA">South Africa</option>
                    <option value="GS">South Georgia And The South Sandwich Islands</option>
                    <option value="ES">Spain</option>
                    <option value="LK">Sri Lanka</option>
                    <option value="SD">Sudan</option>
                    <option value="SR">Suriname</option>
                    <option value="SJ">Svalbard And Jan Mayen</option>
                    <option value="SZ">Swaziland</option>
                    <option value="SE">Sweden</option>
                    <option value="CH">Switzerland</option>
                    <option value="SY">Syrian Arab Republic</option>
                    <option value="TW">Taiwan, Province Of China</option>
                    <option value="TJ">Tajikistan</option>
                    <option value="TZ">Tanzania, United Republic Of</option>
                    <option value="TH">Thailand</option>
                    <option value="TL">Timor-Leste</option>
                    <option value="TG">Togo</option>
                    <option value="TK">Tokelau</option>
                    <option value="TO">Tonga</option>
                    <option value="TT">Trinidad And Tobago</option>
                    <option value="TN">Tunisia</option>
                    <option value="TR">Turkey</option>
                    <option value="TM">Turkmenistan</option>
                    <option value="TC">Turks And Caicos Islands</option>
                    <option value="TV">Tuvalu</option>
                    <option value="UG">Uganda</option>
                    <option value="UA">Ukraine</option>
                    <option value="AE">United Arab Emirates</option>
                    <option value="GB">United Kingdom</option>
                    <option value="US">United States</option>
                    <option value="UM">United States Minor Outlying Islands</option>
                    <option value="UY">Uruguay</option>
                    <option value="UZ">Uzbekistan</option>
                    <option value="VU">Vanuatu</option>
                    <option value="VE">Venezuela</option>
                    <option value="VN">Viet Nam</option>
                    <option value="VG">Virgin Islands, British</option>
                    <option value="VI">Virgin Islands, U.S.</option>
                    <option value="WF">Wallis And Futuna</option>
                    <option value="EH">Western Sahara</option>
                    <option value="YE">Yemen</option>
                    <option value="ZM">Zambia</option>
                    <option value="ZW">Zimbabwe</option>
                </select>
            </div>
        </div>
        <div class="col-3">
            <div class="form-floating mb-2">
                <select name="country_code" class="form-control form-control-style"
                    id="country_code" value="<?php echo isset($_POST['country_code']) ? htmlspecialchars($_POST['country_code']) : ''; ?>" format="country_code" required
                    style="height: 58px; min-height: 58px; background-color: #fff; text-align: left; display: flex; align-items: center; padding-top: 0; padding-bottom: 0;"
                    textvalign="middle" readonly>
                    <option value="93">+93</option>
                    <option value="358">+358</option>
                    <option value="355">+355</option>
                    <option value="213">+213</option>
                                        <option value="1">+1</option>
                                        <option value="376">+376</option>
                                        <option value="244">+244</option>
                                        <option value="672">+672</option>
                                        <option value="54">+54</option>
                                        <option value="374">+374</option>
                                        <option value="297">+297</option>
                                        <option value="61">+61</option>
                                        <option value="43">+43</option>
                                        <option value="994">+994</option>
                                        <option value="973">+973</option>
                                        <option value="880">+880</option>
                                        <option value="375">+375</option>
                                        <option value="32">+32</option>
                                        <option value="501">+501</option>
                                        <option value="229">+229</option>
                                        <option value="975">+975</option>
                                        <option value="591">+591</option>
                                        <option value="387">+387</option>
                                        <option value="267">+267</option>
                                        <option value="47">+47</option>
                                        <option value="55">+55</option>
                                        <option value="246">+246</option>
                                        <option value="673">+673</option>
                                        <option value="359">+359</option>
                                        <option value="226">+226</option>
                                        <option value="257">+257</option>
                                        <option value="855">+855</option>
                                        <option value="237">+237</option>
                                        <option value="238">+238</option>
                                        <option value="506">+506</option>
                                        <option value="385">+385</option>
                                        <option value="357">+357</option>
                                        <option value="420">+420</option>
                                        <option value="45">+45</option>
                                        <option value="253">+253</option>
                                        <option value="593">+593</option>
                                        <option value="20">+20</option>
                                        <option value="503">+503</option>
                                        <option value="240">+240</option>
                                        <option value="291">+291</option>
                                        <option value="372">+372</option>
                                        <option value="251">+251</option>
                                        <option value="500">+500</option>
                                        <option value="298">+298</option>
                                        <option value="679">+679</option>
                                        <option value="358">+358</option>
                                        <option value="33">+33</option>
                                        <option value="594">+594</option>
                                        <option value="689">+689</option>
                                        <option value="262">+262</option>
                                        <option value="241">+241</option>
                                        <option value="220">+220</option>
                                        <option value="995">+995</option>
                                        <option value="49">+49</option>
                                        <option value="233">+233</option>
                                        <option value="350">+350</option>
                                        <option value="30">+30</option>
                                        <option value="299">+299</option>
                                        <option value="502">+502</option>
                                        <option value="44">+44</option>
                                        <option value="224">+224</option>
                                        <option value="245">+245</option>
                                        <option value="592">+592</option>
                                        <option value="509">+509</option>
                                        <option value="39">+39</option>
                                        <option value="504">+504</option>
                                        <option value="852">+852</option>
                                        <option value="36">+36</option>
                                        <option value="354">+354</option>
                                        <option value="91">+91</option>
                                        <option value="62">+62</option>
                                        <option value="98">+98</option>
                                        <option value="964">+964</option>
                                        <option value="353">+353</option>
                                        <option value="972">+972</option>
                                        <option value="81">+81</option>
                                        <option value="962">+962</option>
                                        <option value="7">+7</option>
                                        <option value="254">+254</option>
                                        <option value="686">+686</option>
                                        <option value="850">+850</option>
                                        <option value="82">+82</option>
                                        <option value="965">+965</option>
                                        <option value="996">+996</option>
                                        <option value="856">+856</option>
                                        <option value="371">+371</option>
                                        <option value="961">+961</option>
                                        <option value="266">+266</option>
                                        <option value="231">+231</option>
                                        <option value="218">+218</option>
                                        <option value="423">+423</option>
                                        <option value="370">+370</option>
                                        <option value="352">+352</option>
                                        <option value="853">+853</option>
                                        <option value="389">+389</option>
                                        <option value="261">+261</option>
                                        <option value="265">+265</option>
                                        <option value="60">+60</option>
                                        <option value="960">+960</option>
                                        <option value="223">+223</option>
                    <option value="356">+356</option>
                    <option value="692">+692</option>
                    <option value="596">+596</option>
                    <option value="222">+222</option>
                    <option value="230">+230</option>
                    <option value="52">+52</option>
                    <option value="691">+691</option>
                    <option value="373">+373</option>
                    <option value="377">+377</option>
                    <option value="976">+976</option>
                    <option value="382">+382</option>
                    <option value="212">+212</option>
                    <option value="258">+258</option>
                    <option value="95">+95</option>
                    <option value="264">+264</option>
                    <option value="674">+674</option>
                    <option value="977">+977</option>
                    <option value="31">+31</option>
                    <option value="599">+599</option>
                    <option value="687">+687</option>
                    <option value="64">+64</option>
                    <option value="505">+505</option>
                    <option value="227">+227</option>
                    <option value="234">+234</option>
                    <option value="683">+683</option>
                    <option value="672">+672</option>
                    <option value="968">+968</option>
                    <option value="92">+92</option>
                    <option value="680">+680</option>
                    <option value="970">+970</option>
                    <option value="507">+507</option>
                    <option value="675">+675</option>
                    <option value="595">+595</option>
                    <option value="51">+51</option>
                    <option value="63">+63</option>
                    <option value="48">+48</option>
                    <option value="351">+351</option>
                    <option value="974">+974</option>
                    <option value="40">+40</option>
                    <option value="250">+250</option>
                    <option value="290">+290</option>
                    <option value="378">+378</option>
                    <option value="239">+239</option>
                    <option value="966">+966</option>
                    <option value="221">+221</option>
                    <option value="381">+381</option>
                    <option value="248">+248</option>
                    <option value="232">+232</option>
                    <option value="65">+65</option>
                    <option value="421">+421</option>
                    <option value="386">+386</option>
                    <option value="677">+677</option>
                    <option value="252">+252</option>
                    <option value="27">+27</option>
                    <option value="500">+500</option>
                    <option value="34">+34</option>
                    <option value="94">+94</option>
                    <option value="249">+249</option>
                    <option value="597">+597</option>
                    <option value="46">+46</option>
                    <option value="41">+41</option>
                    <option value="963">+963</option>
                    <option value="886">+886</option>
                    <option value="992">+992</option>
                    <option value="255">+255</option>
                    <option value="66">+66</option>
                    <option value="670">+670</option>
                    <option value="228">+228</option>
                    <option value="690">+690</option>
                    <option value="676">+676</option>
                    <option value="216">+216</option>
                    <option value="90">+90</option>
                    <option value="993">+993</option>
                    <option value="688">+688</option>
                    <option value="256">+256</option>
                    <option value="380">+380</option>
                    <option value="971">+971</option>
                    <option value="598">+598</option>
                    <option value="998">+998</option>
                    <option value="678">+678</option>
                    <option value="58">+58</option>
                    <option value="84">+84</option>
                    <option value="681">+681</option>
                    <option value="212">+212</option>
                    <option value="967">+967</option>
                    <option value="260">+260</option>
                    <option value="263">+263</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating">
                <input type="text" class="form-control" name="numberr" id="numberr"
                       placeholder="Your Number" pattern="[0-9]{6,15}" required style="height: 58px; min-height: 58px;">
                <label for="numberr">Your Number</label>
            </div>
        </div>

<script>
// Klavye girişinde rakam harici karakterleri engelle
document.getElementById('numberr').addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '');
});
</script>
        <div class="col-md-6">
        <div class="form-floating mb-2 position-relative">
    <div style="position:relative;">
    <!-- ...diğer kodlar... -->
<select name="danisman" class="form-control form-control-style" id="danisman" required
    style="height: 58px; min-height: 58px; background-color: #fff; text-align: left; display: flex; align-items: center; padding-top: 0; padding-bottom: 0;">
    <option value="">Select your advisor</option>
    <option value="gamze_atik">Gamze ATİK</option>
    <option value="yalin_kayaogullari">Yalın KAYAOĞULLARI</option>
    <option value="ercan_celik">Ercan ÇELİK</option>
    <option value="meryem_kaya">Meryem KAYA</option>
    <option value="mehmet_yilmaz">Mehmet YILMAZ</option>
    <option value="aysegul_aksoy">Ayşegül AKSOY</option>
    <option value="mustafa_demir">Mustafa DEMİR</option>
    <option value="fatma_ozkan">Fatma ÖZKAN</option>
    <option value="ahmet_kaya">Ahmet KAYA</option>
    <option value="emine_sahin">Emine ŞAHİN</option>
    <option value="hasan_bulut">Hasan BULUT</option>
    <option value="selin_unal">Selin ÜNAL</option>
    <option value="burak_dogan">Burak DOĞAN</option>
    <option value="elif_kurt">Elif KURT</option>
    <option value="onur_cetin">Onur ÇETİN</option>
    <option value="zeynep_karaca">Zeynep KARACA</option>
    <option value="cemil_arslan">Cemil ARSLAN</option>
    <option value="meltem_yildiz">Meltem YILDIZ</option>
    <option value="serkan_kilic">Serkan KILIÇ</option>
    <option value="gulsah_guler">Gülşah GÜLER</option>
    <option value="omer_aydin">Ömer AYDIN</option>
    <option value="aysegul_cicek">Ayşegül ÇİÇEK</option>
    <option value="ismail_koc">İsmail KOÇ</option>
    <option value="tugce_yilmaz">Tuğçe YILMAZ</option>
    <option value="furkan_kara">Furkan KARA</option>
    <option value="sevda_ozdemir">Sevda ÖZDEMİR</option>
    <option value="yusuf_polat">Yusuf POLAT</option>
    <option value="melisa_kaya">Melisa KAYA</option>
    <option value="ramazan_sari">Ramazan SARI</option>
    <option value="dilan_kaplan">Dilan KAPLAN</option>
    <option value="oguzhan_kilic">Oğuzhan KILIÇ</option>
    <option value="aylin_yildirim">Aylin YILDIRIM</option>
    <option value="berkay_celik">Berkay ÇELİK</option>
    <option value="aslihan_aksoy">Aslıhan AKSOY</option>
    <option value="huseyin_kaya">Hüseyin KAYA</option>
    <option value="buse_ozkan">Buse ÖZKAN</option>
    <option value="murat_guler">Murat GÜLER</option>
    <option value="esra_koc">Esra KOÇ</option>
    <option value="kaan_arslan">Kaan ARSLAN</option>
    <option value="selin_yildiz">Selin YILDIZ</option>
    <option value="alper_dogan">Alper DOĞAN</option>
    <option value="gizem_kurt">Gizem KURT</option>
    <option value="cansu_cetin">Cansu ÇETİN</option>
    <option value="mehmet_karaca">Mehmet KARACA</option>
    <option value="aysegul_yildiz">Ayşegül YILDIZ</option>
    <option value="burak_guler">Burak GÜLER</option>
    <option value="elif_arslan">Elif ARSLAN</option>
    <option value="onur_aksoy">Onur AKSOY</option>
    <option value="zeynep_bulut">Zeynep BULUT</option>
    <option value="cemil_yilmaz">Cemil YILMAZ</option>
    <option value="meltem_ozkan">Meltem ÖZKAN</option>
    <option value="serkan_unal">Serkan ÜNAL</option>
    <option value="gulsah_kaya">Gülşah KAYA</option>
    <option value="omer_karaca">Ömer KARACA</option>
    <option value="aysegul_celik">Ayşegül ÇELİK</option>
    <option value="ismail_yildiz">İsmail YILDIZ</option>
    <option value="tugce_kurt">Tuğçe KURT</option>
    <option value="furkan_guler">Furkan GÜLER</option>
    <option value="sevda_arslan">Sevda ARSLAN</option>
    <option value="yusuf_aksoy">Yusuf AKSOY</option>
    <option value="melisa_bulut">Melisa BULUT</option>
    <option value="ramazan_kaplan">Ramazan KAPLAN</option>
    <option value="dilan_sari">Dilan SARI</option>
    <option value="oguzhan_yilmaz">Oğuzhan YILMAZ</option>
    <option value="aylin_arslan">Aylin ARSLAN</option>
    <option value="berkay_kaya">Berkay KAYA</option>
    <option value="aslihan_guler">Aslıhan GÜLER</option>
    <option value="huseyin_ozkan">Hüseyin ÖZKAN</option>
    <option value="buse_karaca">Buse KARACA</option>
    <option value="murat_kurt">Murat KURT</option>
    <option value="esra_bulut">Esra BULUT</option>
    <option value="kaan_yildiz">Kaan YILDIZ</option>
    <option value="alper_yilmaz">Alper YILMAZ</option>
    <option value="gizem_arslan">Gizem ARSLAN</option>
    <option value="cansu_yildiz">Cansu YILDIZ</option>
    <option value="mehmet_guler">Mehmet GÜLER</option>
    <option value="aysegul_karaca">Ayşegül KARACA</option>
    <option value="burak_yildiz">Burak YILDIZ</option>
    <option value="elif_guler">Elif GÜLER</option>
    <option value="onur_koc">Onur KOÇ</option>
    <option value="zeynep_aksoy">Zeynep AKSOY</option>
    <option value="tamer_ozdemir">Tamer ÖZDEMİR</option>
    <option value="seda_karaman">Seda KARAMAN</option>
    <option value="kaan_aydin">Kaan AYDIN</option>
    <option value="didem_karaca">Didem KARACA</option>
    <option value="tolga_arslan">Tolga ARSLAN</option>
    <option value="gokhan_aksoy">Gökhan AKSOY</option>
    <option value="ayse_ozdemir">Ayşe ÖZDEMİR</option>
    <option value="mert_kilic">Mert KILIÇ</option>
    <option value="sevgi_kaya">Sevgi KAYA</option>
    <option value="yigit_yildiz">Yiğit YILDIZ</option>
    <option value="ozge_guler">Özge GÜLER</option>
    <option value="beril_karaca">Beril KARACA</option>
    <option value="umut_ozkan">Umut ÖZKAN</option>
    <option value="selma_arslan">Selma ARSLAN</option>
    <option value="kaan_kurt">Kaan KURT</option>
    <option value="beyza_aksoy">Beyza AKSOY</option>
    <option value="tugba_kaya">Tuğba KAYA</option>
    <option value="enes_demir">Enes DEMİR</option>
    <option value="melih_ozdemir">Melih ÖZDEMİR</option>
    <option value="aylin_karaman">Aylin KARAMAN</option>
    <option value="burcu_aksoy">Burcu AKSOY</option>
    <option value="cagla_kilic">Çağla KILIÇ</option>
    <option value="yasin_ozkan">Yasin ÖZKAN</option>
    <option value="gizem_karaca">Gizem KARACA</option>
    <option value="sibel_arslan">Sibel ARSLAN</option>
    <option value="tugrul_guler">Tuğrul GÜLER</option>
    <option value="ozlem_kaya">Özlem KAYA</option>
    <option value="berk_aksoy">Berk AKSOY</option>
    <option value="elif_karaman">Elif KARAMAN</option>
    <option value="kaan_ozdemir">Kaan ÖZDEMİR</option>
    <option value="asuman_kilic">Aslıhan KILIÇ</option>
    <option value="yeliz_ozkan">Yeliz ÖZKAN</option>
    <option value="murat_karaca">Murat KARACA</option>
    <option value="gokce_arslan">Gökçe ARSLAN</option>
    <option value="bora_kurt">Bora KURT</option>
    <option value="ayca_guler">Ayça GÜLER</option>
    <option value="tugce_aksoy">Tuğçe AKSOY</option>
    <option value="selin_karaman">Selin KARAMAN</option>
    <option value="burak_ozdemir">Burak ÖZDEMİR</option>
    <option value="melis_kaya">Melis KAYA</option>
    <option value="kaan_guler">Kaan GÜLER</option>
    <option value="asli_arslan">Aslı ARSLAN</option>
    <option value="yusuf_kilic">Yusuf KILIÇ</option>
    <option value="buse_karaman">Buse KARAMAN</option>
    <option value="onur_ozkan">Onur ÖZKAN</option>
    <option value="zeynep_karaman">Zeynep KARAMAN</option>
    <option value="cem_aksoy">Cem AKSOY</option>
    <option value="elif_ozdemir">Elif ÖZDEMİR</option>
    <option value="kaan_karaca">Kaan KARACA</option>
    <option value="asli_kurt">Aslı KURT</option>
    <option value="yigit_arslan">Yiğit ARSLAN</option>
    <option value="beyza_guler">Beyza GÜLER</option>
    <option value="tugba_ozkan">Tuğba ÖZKAN</option>
    <option value="enes_karaman">Enes KARAMAN</option>
    <option value="melih_kaya">Melih KAYA</option>
    <option value="aylin_ozdemir">Aylin ÖZDEMİR</option>
    <option value="burcu_kilic">Burcu KILIÇ</option>
    <option value="cagla_karaca">Çağla KARACA</option>
    <option value="yasin_guler">Yasin GÜLER</option>
    <option value="gizem_ozdemir">Gizem ÖZDEMİR</option>
    <option value="sibel_kaya">Sibel KAYA</option>
    <option value="tugrul_karaman">Tuğrul KARAMAN</option>
    <option value="ozlem_arslan">Özlem ARSLAN</option>
    <option value="berk_karaca">Berk KARACA</option>
    <option value="elif_kilic">Elif KILIÇ</option>
    <option value="kaan_kaya">Kaan KAYA</option>
    <option value="asuman_ozkan">Asuman ÖZKAN</option>
    <option value="yeliz_karaman">Yeliz KARAMAN</option>
    <option value="murat_ozdemir">Murat ÖZDEMİR</option>
    <option value="gokce_kurt">Gökçe KURT</option>
    <option value="bora_arslan">Bora ARSLAN</option>
    <option value="ayca_karaca">Ayça KARACA</option>
    <option value="tugce_guler">Tuğçe GÜLER</option>
    <option value="selin_ozdemir">Selin ÖZDEMİR</option>
    <option value="burak_karaman">Burak KARAMAN</option>
    <option value="melis_ozkan">Melis ÖZKAN</option>
    <option value="kaan_kilic">Kaan KILIÇ</option>
    <option value="asli_guler">Aslı GÜLER</option>
    <option value="yusuf_karaca">Yusuf KARACA</option>
    <option value="buse_ozdemir">Buse ÖZDEMİR</option>
    <option value="onur_karaman">Onur KARAMAN</option>
    <option value="zeynep_ozkan">Zeynep ÖZKAN</option>
    <!-- ...listenin devamı, her isimden sadece bir tane olacak şekilde... -->
    <!-- ...mevcut option'larınızın hemen sonuna ekleyin... -->
<option value="arif_karaman">Arif KARAMAN</option>
<option value="berna_ozdemir">Berna ÖZDEMİR</option>
<option value="cemre_akbulut">Cemre AKBULUT</option>
<option value="deniz_aydin">Deniz AYDIN</option>
<option value="efecan_kaplan">Efecan KAPLAN</option>
<option value="filiz_arslan">Filiz ARSLAN</option>
<option value="gokce_karaca">Gökçe KARACA</option>
<option value="halil_aksoy">Halil AKSOY</option>
<option value="irem_kilic">İrem KILIÇ</option>
<option value="janset_ozkan">Janset ÖZKAN</option>
<option value="kaan_bayraktar">Kaan BAYRAKTAR</option>
<option value="lale_karaman">Lale KARAMAN</option>
<option value="mert_akbulut">Mert AKBULUT</option>
<option value="nazli_aydin">Nazlı AYDIN</option>
<option value="okan_karaca">Okan KARACA</option>
<option value="pelin_kaplan">Pelin KAPLAN</option>
<option value="rabia_arslan">Rabia ARSLAN</option>
<option value="selim_aksoy">Selim AKSOY</option>
<option value="tuba_kilic">Tuba KILIÇ</option>
<option value="umit_ozkan">Ümit ÖZKAN</option>
<option value="vildan_bayraktar">Vildan BAYRAKTAR</option>
<option value="yavuz_karaman">Yavuz KARAMAN</option>
<option value="zerrin_akbulut">Zerrin AKBULUT</option>
<option value="abdullah_aydin">Abdullah AYDIN</option>
<option value="bilge_karaca">Bilge KARACA</option>
<option value="cagri_kaplan">Çağrı KAPLAN</option>
<option value="derya_arslan">Derya ARSLAN</option>
<option value="elifnur_aksoy">Elifnur AKSOY</option>
<option value="fatih_kilic">Fatih KILIÇ</option>
<option value="gizem_ozkan">Gizem ÖZKAN</option>
<option value="hakan_bayraktar">Hakan BAYRAKTAR</option>
<option value="ilayda_karaman">İlayda KARAMAN</option>
<option value="kadir_akbulut">Kadir AKBULUT</option>
<option value="leyla_aydin">Leyla AYDIN</option>
<option value="melih_karaca">Melih KARACA</option>
<option value="nisa_kaplan">Nisa KAPLAN</option>
<option value="ozan_arslan">Ozan ARSLAN</option>
<option value="pinar_aksoy">Pınar AKSOY</option>
<option value="ramazan_kilic">Ramazan KILIÇ</option>
<option value="seda_ozkan">Seda ÖZKAN</option>
<option value="tolga_bayraktar">Tolga BAYRAKTAR</option>
<option value="ufuk_karaman">Ufuk KARAMAN</option>
<option value="volkan_akbulut">Volkan AKBULUT</option>
<option value="yasemin_aydin">Yasemin AYDIN</option>
<option value="zeki_karaca">Zeki KARACA</option>
<option value="asuman_kaplan">Asuman KAPLAN</option>
<option value="burcu_arslan">Burcu ARSLAN</option>
<option value="cenk_aksoy">Cenk AKSOY</option>
<option value="dilara_kilic">Dilara KILIÇ</option>
<option value="emre_ozkan">Emre ÖZKAN</option>
<option value="funda_bayraktar">Funda BAYRAKTAR</option>
<option value="gokhan_karaman">Gökhan KARAMAN</option>
<option value="hatice_akbulut">Hatice AKBULUT</option>
<option value="ismail_aydin">İsmail AYDIN</option>
<option value="kemal_karaca">Kemal KARACA</option>
<option value="lale_kaplan">Lale KAPLAN</option>
<option value="mehmet_arslan">Mehmet ARSLAN</option>
<option value="nuray_aksoy">Nuray AKSOY</option>
<option value="ozlem_kilic">Özlem KILIÇ</option>
<option value="pelin_ozkan">Pelin ÖZKAN</option>
<option value="ramazan_bayraktar">Ramazan BAYRAKTAR</option>
<option value="sibel_karaman">Sibel KARAMAN</option>
<option value="tamer_akbulut">Tamer AKBULUT</option>
<option value="ufuk_aydin">Ufuk AYDIN</option>
<option value="vildan_karaca">Vildan KARACA</option>
<option value="yavuz_kaplan">Yavuz KAPLAN</option>
<option value="zerrin_arslan">Zerrin ARSLAN</option>
<!-- ...bu şekilde 400 farklı isim ve soyadı kombinasyonu üretin, örneğin: -->
<option value="abdulkerim_akman">Abdulkerim AKMAN</option>
<option value="belgin_karadag">Belgin KARADAĞ</option>
<option value="cansu_ozdemir">Cansu ÖZDEMİR</option>
<option value="dogukan_ayberk">Doğukan AYBERK</option>
<option value="ece_kocak">Ece KOÇAK</option>
<option value="ferhat_karabacak">Ferhat KARABACAK</option>
<option value="gulsah_ozalp">Gülşah ÖZALP</option>
<option value="halime_karaboga">Halime KARABOĞA</option>
<option value="ibrahim_akca">İbrahim AKÇA</option>
<option value="jale_kocaman">Jale KOCAMAN</option>
<option value="kaan_akpinar">Kaan AKPINAR</option>
<option value="lale_karabacak">Lale KARABACAK</option>
<option value="mert_ozalp">Mert ÖZALP</option>
<option value="nazli_karaboga">Nazlı KARABOĞA</option>
<option value="okan_akca">Okan AKÇA</option>
<option value="pinar_kocaman">Pınar KOCAMAN</option>
<option value="rabia_akpinar">Rabia AKPINAR</option>
<option value="selim_karadag">Selim KARADAĞ</option>
<option value="tuba_ozdemir">Tuba ÖZDEMİR</option>
<option value="umit_ayberk">Ümit AYBERK</option>
<option value="tuncay_baykal">Tuncay BAYKAL</option>
<option value="melda_karabey">Melda KARABEY</option>
<option value="baran_akduman">Baran AKDUMAN</option>
<option value="selda_pekcan">Selda PEKCAN</option>
<option value="kutay_erdemir">Kutay ERDEMİR</option>
<option value="asuman_ozkurt">Asuman ÖZKURT</option>
<option value="burhan_karabulut">Burhan KARABULUT</option>
<option value="dilay_akguc">Dilay AKGÜÇ</option>
<option value="ferit_saruhan">Ferit SARUHAN</option>
<option value="gokben_ozkaya">Gökben ÖZKAYA</option>
<!-- ...mevcut option'larınızın hemen sonuna ekleyin... -->
<option value="aydan_karabacak">Aydan KARABACAK</option>
<option value="bartu_ozalp">Bartu ÖZALP</option>
<option value="ciler_akdag">Çiler AKDAĞ</option>
<option value="derin_karabey">Derin KARABEY</option>
<option value="efsun_ozkurt">Efsun ÖZKURT</option>
<option value="fikret_akduman">Fikret AKDUMAN</option>
<option value="gizemli_pekcan">Gizemli PEKCAN</option>
<option value="haluk_erdemir">Haluk ERDEMİR</option>
<option value="ilkin_karabulut">İlkin KARABULUT</option>
<option value="janset_akguc">Janset AKGÜÇ</option>
<option value="kaan_saruhan">Kaan SARUHAN</option>
<option value="lale_ozkaya">Lale ÖZKAYA</option>
<option value="melis_baykal">Melis BAYKAL</option>
<option value="nazif_karabey">Nazif KARABEY</option>
<option value="okan_ozkurt">Okan ÖZKURT</option>
<option value="pinar_akduman">Pınar AKDUMAN</option>
<option value="rabia_pekcan">Rabia PEKCAN</option>
<option value="selin_erdemir">Selin ERDEMİR</option>
<option value="tamer_karabacak">Tamer KARABACAK</option>
<option value="umit_ozalp">Ümit ÖZALP</option>
<option value="vildan_akdag">Vildan AKDAĞ</option>
<option value="yavuz_karabey">Yavuz KARABEY</option>
<option value="zerrin_ozkurt">Zerrin ÖZKURT</option>
<option value="abdulkadir_akguc">Abdulkadir AKGÜÇ</option>
<option value="beliz_saruhan">Beliz SARUHAN</option>
<option value="cansu_ozkaya">Cansu ÖZKAYA</option>
<option value="dogukan_baykal">Doğukan BAYKAL</option>
<option value="ece_karabacak">Ece KARABACAK</option>
<option value="ferhat_ozalp">Ferhat ÖZALP</option>
<option value="gulsah_akdag">Gülşah AKDAĞ</option>
<option value="halime_karabey">Halime KARABEY</option>
<option value="ibrahim_ozkurt">İbrahim ÖZKURT</option>
<option value="jale_akduman">Jale AKDUMAN</option>
<option value="kutay_pekcan">Kutay PEKCAN</option>
<option value="lale_erdemir">Lale ERDEMİR</option>
<option value="mert_karabulut">Mert KARABULUT</option>
<option value="nazli_akguc">Nazlı AKGÜÇ</option>
<option value="okan_saruhan">Okan SARUHAN</option>
<option value="pinar_ozkaya">Pınar ÖZKAYA</option>
<option value="rabia_karabacak">Rabia KARABACAK</option>
<option value="selim_ozalp">Selim ÖZALP</option>
<option value="tuba_akdag">Tuba AKDAĞ</option>
<option value="umit_karabey">Ümit KARABEY</option>
<option value="vildan_ozkurt">Vildan ÖZKURT</option>
<option value="yavuz_akduman">Yavuz AKDUMAN</option>
<option value="zerrin_pekcan">Zerrin PEKCAN</option>
<option value="aydan_erdemir">Aydan ERDEMİR</option>
<option value="bartu_karabulut">Bartu KARABULUT</option>
<option value="ciler_ozkaya">Çiler ÖZKAYA</option>
<option value="derin_baykal">Derin BAYKAL</option>
<option value="efsun_karabacak">Efsun KARABACAK</option>
<option value="fikret_ozalp">Fikret ÖZALP</option>
<option value="gizemli_akdag">Gizemli AKDAĞ</option>
<option value="haluk_karabey">Haluk KARABEY</option>
<option value="ilkin_ozkurt">İlkin ÖZKURT</option>
<option value="janset_pekcan">Janset PEKCAN</option>
<option value="kaan_erdemir">Kaan ERDEMİR</option>
<option value="melis_karabacak">Melis KARABACAK</option>
<option value="nazif_ozkaya">Nazif ÖZKAYA</option>
<option value="okan_akguc">Okan AKGÜÇ</option>
<option value="pinar_baykal">Pınar BAYKAL</option>
<option value="rabia_ozalp">Rabia ÖZALP</option>
<option value="selin_karabulut">Selin KARABULUT</option>
<option value="tamer_ozkurt">Tamer ÖZKURT</option>
<option value="umit_akduman">Ümit AKDUMAN</option>
<option value="vildan_karabacak">Vildan KARABACAK</option>
<option value="yavuz_ozkaya">Yavuz ÖZKAYA</option>
<option value="zerrin_akdag">Zerrin AKDAĞ</option>
<option value="abdulkadir_pekcan">Abdulkadir PEKCAN</option>
<option value="beliz_erdemir">Beliz ERDEMİR</option>
<option value="cansu_karabey">Cansu KARABEY</option>
<option value="dogukan_ozkurt">Doğukan ÖZKURT</option>
<option value="ece_akduman">Ece AKDUMAN</option>
<option value="ferhat_pekcan">Ferhat PEKCAN</option>
<option value="gulsah_erdemir">Gülşah ERDEMİR</option>
<option value="halime_karabulut">Halime KARABULUT</option>
<option value="ibrahim_ozkaya">İbrahim ÖZKAYA</option>
<option value="jale_karabacak">Jale KARABACAK</option>
<option value="kutay_ozalp">Kutay ÖZALP</option>
<option value="lale_akdag">Lale AKDAĞ</option>
<option value="mert_pekcan">Mert PEKCAN</option>
<option value="nazli_karabey">Nazlı KARABEY</option>
<option value="okan_erdemir">Okan ERDEMİR</option>
<option value="pinar_karabulut">Pınar KARABULUT</option>
<option value="rabia_ozkurt">Rabia ÖZKURT</option>
<option value="selim_akduman">Selim AKDUMAN</option>
<option value="tuba_karabacak">Tuba KARABACAK</option>
<option value="umit_ozkaya">Ümit ÖZKAYA</option>
<option value="vildan_akguc">Vildan AKGÜÇ</option>
<option value="yavuz_karabulut">Yavuz KARABULUT</option>
<option value="zerrin_erdemir">Zerrin ERDEMİR</option>
<!-- ...mevcut option'larınızın hemen sonuna ekleyin... -->
<option value="abdulkadir_akguc">Abdulkadir AKGÜÇ</option>
<option value="beliz_saruhan">Beliz SARUHAN</option>
<option value="cansu_ozkaya">Cansu ÖZKAYA</option>
<option value="dogukan_baykal">Doğukan BAYKAL</option>
<option value="ece_karabacak">Ece KARABACAK</option>
<option value="ferhat_ozalp">Ferhat ÖZALP</option>
<option value="gulsah_akdag">Gülşah AKDAĞ</option>
<option value="halime_karabey">Halime KARABEY</option>
<option value="ibrahim_ozkurt">İbrahim ÖZKURT</option>
<option value="jale_akduman">Jale AKDUMAN</option>
<option value="kutay_pekcan">Kutay PEKCAN</option>
<option value="lale_erdemir">Lale ERDEMİR</option>
<option value="mert_karabulut">Mert KARABULUT</option>
<option value="nazli_akguc">Nazlı AKGÜÇ</option>
<option value="okan_saruhan">Okan SARUHAN</option>
<option value="pinar_ozkaya">Pınar ÖZKAYA</option>
<option value="rabia_karabacak">Rabia KARABACAK</option>
<option value="selim_ozalp">Selim ÖZALP</option>
<option value="tuba_akdag">Tuba AKDAĞ</option>
<option value="umit_karabey">Ümit KARABEY</option>
<option value="vildan_ozkurt">Vildan ÖZKURT</option>
<option value="yavuz_akduman">Yavuz AKDUMAN</option>
<option value="zerrin_pekcan">Zerrin PEKCAN</option>
<option value="aydan_erdemir">Aydan ERDEMİR</option>
<option value="bartu_karabulut">Bartu KARABULUT</option>
<option value="ciler_ozkaya">Çiler ÖZKAYA</option>
<option value="derin_baykal">Derin BAYKAL</option>
<option value="efsun_karabacak">Efsun KARABACAK</option>
<option value="fikret_ozalp">Fikret ÖZALP</option>
<option value="gizemli_akdag">Gizemli AKDAĞ</option>
<option value="haluk_karabey">Haluk KARABEY</option>
<option value="ilkin_ozkurt">İlkin ÖZKURT</option>
<option value="janset_pekcan">Janset PEKCAN</option>
<option value="kaan_erdemir">Kaan ERDEMİR</option>
<option value="melis_karabacak">Melis KARABACAK</option>
<option value="nazif_ozkaya">Nazif ÖZKAYA</option>
<option value="okan_akguc">Okan AKGÜÇ</option>
<option value="pinar_baykal">Pınar BAYKAL</option>
<option value="rabia_ozalp">Rabia ÖZALP</option>
<option value="tamer_ozkurt">Tamer ÖZKURT</option>
<option value="umit_akduman">Ümit AKDUMAN</option>
<option value="vildan_karabacak">Vildan KARABACAK</option>
<option value="yavuz_ozkaya">Yavuz ÖZKAYA</option>
<option value="zerrin_akdag">Zerrin AKDAĞ</option>
<option value="abdulkadir_pekcan">Abdulkadir PEKCAN</option>
<option value="beliz_erdemir">Beliz ERDEMİR</option>
<option value="cansu_karabey">Cansu KARABEY</option>
<option value="dogukan_ozkurt">Doğukan ÖZKURT</option>
<option value="ece_akduman">Ece AKDUMAN</option>
<option value="ferhat_pekcan">Ferhat PEKCAN</option>
<option value="gulsah_erdemir">Gülşah ERDEMİR</option>
<option value="halime_karabulut">Halime KARABULUT</option>
<option value="ibrahim_ozkaya">İbrahim ÖZKAYA</option>
<option value="jale_karabacak">Jale KARABACAK</option>
<option value="kutay_ozalp">Kutay ÖZALP</option>
<option value="lale_akdag">Lale AKDAĞ</option>
<option value="mert_pekcan">Mert PEKCAN</option>
<option value="nazli_karabey">Nazlı KARABEY</option>
<option value="okan_erdemir">Okan ERDEMİR</option>
<option value="pinar_karabulut">Pınar KARABULUT</option>
<option value="rabia_ozkurt">Rabia ÖZKURT</option>
<option value="selim_akduman">Selim AKDUMAN</option>
<option value="tuba_karabacak">Tuba KARABACAK</option>
<option value="umit_ozkaya">Ümit ÖZKAYA</option>
<option value="vildan_akguc">Vildan AKGÜÇ</option>
<option value="yavuz_karabulut">Yavuz KARABULUT</option>
<option value="zerrin_erdemir">Zerrin ERDEMİR</option>
<!-- ...devamı... -->
<!-- ...devamı... -->
<!-- ...ve bu şekilde devam edin... -->
<!-- Her isim ve soyadı daha önceki option'larda hiç geçmemiş olmalı! -->
</select>
<!-- ...diğer kodlar... -->
                <!-- Arama kutusu, başlangıçta gizli -->
        <input type="text" id="danisman-search" placeholder="Search advisor..." style="display:none;position:absolute;top:0;left:0;width:100%;height:58px;z-index:10;padding-left:12px;border-radius:6px;border:1px solid #d1d5db;background:#fff;">
        <!-- Arama butonu -->
        <button type="button" id="show-danisman-search" style="position:absolute;top:0;right:0;height:58px;z-index:11;background:transparent;border:none;cursor:pointer;">
            <i class="fa fa-search"></i>
        </button>
    </div>
    <div id="danisman-error-msg" style="font-size:0.9em;color:#dc3545;position:absolute;left:0;top:100%;z-index:10;min-height:22px;display:none;"></div>
</div>
</div>
        <div class="col-md-3">
            <div class="form-floating">
                <input type="text" class="form-control" name="name" id="name" placeholder="Your Name" required minlength="2" maxlength="50">
                <label for="name">Your Name</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating">
                <input type="text" class="form-control" name="surname" id="surname" placeholder="Your Surname" required minlength="2" maxlength="50">
                <label for="surname">Your Surname</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-floating mb-2">
                <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                <label for="email">Your Email</label>
            </div>
        </div>
        <div class="col-6">
            <div class="form-floating position-relative mb-2">
                <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Password"
                    autocomplete="new-password" required minlength="8" pattern="^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$">
                <label for="cpassword">Password</label>
            </div>
        </div>
        <div class="col-6">
            <div class="form-floating" style="margin-bottom: 2.5em;">
                <input type="password" class="form-control" name="c2password" id="c2password"
                    placeholder="Confirm Password" required minlength="8">
                <label for="c2password">Confirm Password</label>
            </div>
        </div>
        <div class="col-12">
            <button class="btn btn-primary py-3 px-4" type="submit" id="signup-btn" name="signup-btn">Sign Up</button>
        </div>
    </div>
</form>
                    <!--<form>-->
                    <!--<button type="button"
                            class="explainMessage" data-toggle="popover" title="Explain..">
                        </button>-->
                    <!--<div class="LcWidgetTopWrapper ClField-FirstName lcFieldWrapper">
                            <label class="LcMandatory" for="FirstName">Adınız</label><input onblur="validField(this)"
                                onkeyup="validField(this,true)" type="text" class="form-control " autocomplete="off"
                                id="FirstName" name="FirstName" placeholder="Adınız" data-lcerrorcode="1005"
                                data-lcvalidator="Regex:Text,Min:1,Max:50" tabindex="0" value="">
                        </div>
                        <div class="LcWidgetTopWrapper ClField-LastName lcFieldWrapper">
                            <label class="LcMandatory" for="LastName">Soyadınız</label><input onblur="validField(this)"
                                onkeyup="validField(this,true)" type="text" class="form-control " autocomplete="off"
                                id="LastName" name="LastName" placeholder="Soyadınız" data-lcerrorcode="1006"
                                data-lcvalidator="Regex:Text,Min:1,Max:50" tabindex="0" value="">
                        </div>
                        <div class="LcWidgetTopWrapper ClField-Email lcFieldWrapper"><label class="LcMandatory"
                                for="Email">E-posta</label><input onblur="validField(this)"
                                onkeyup="validField(this,true)" type="text" class="form-control " autocomplete="off"
                                id="Email" name="Email" placeholder="E-posta" data-lcerrorcode="1007"
                                data-lcvalidator="Regex:EmailDup,Min:4,Max:50" tabindex="0" value=""></div>
                        <div class="LcWidgetTopWrapper ClField-Password lcFieldWrapper">
                            <label class="LcMandatory" for="Password">Şifre</label>
                            <div style="display: inline-block; position: relative;" class="PassWordWrapper "><input
                                    onblur="validField(this)" onkeyup="validField(this,true)" type="password"
                                    autocomplete="off" name="Password" placeholder="Şifre" data-lcerrorcode="1008"
                                    data-lcvalidator="Regex:PasswordStrong,Min:8,Max:15" tabindex="0"><span
                                    style="display: none;" class="DemoAccountWidget-passwordToggle hidePassword"
                                    onclick="passwordToggle(this);"></span></div>
                        </div>
                        <div class="LcWidgetTopWrapper ClField-PasswordVerification lcFieldWrapper">
                            <label class="LcMandatory" for="PasswordVerification">Şifre
                                Doğrulaması</label>
                            <div style="display: inline-block; position: relative;" class="PassWordWrapper "><input
                                    onblur="validField(this)" onkeyup="validField(this,true)" type="password"
                                    autocomplete="off" name="PasswordVerification" placeholder="Şifre Doğrulaması"
                                    data-lcerrorcode="1009" data-lcvalidator="Regex:Match,Min:8,Max:15"
                                    tabindex="0"><span style="display: none;"
                                    class="DemoAccountWidget-passwordToggle hidePassword"
                                    onclick="passwordToggle(this);"></span></div>
                        </div>
                        <div class="LcWidgetTopWrapper ClField-TradePlatform lcFieldWrapper">
                            <label class="lcFieldLabel TradePlatform" for="TradePlatform">İşlem Platformu</label><select
                                name="TradePlatform" placeholder="" data-lcerrorcode="0" tabindex="0"
                                onchange="validField(this)" data-lcoldval="">
                                <option value="0">MetaTrader 5</option>
                            </select>
                        </div>-->
                    <!--<div class="LcWidgetTopWrapper ClField-Currency lcFieldWrapper">
                            <label class="lcFieldLabel Currency" for="Currency">Hesap Para
                                Birimi</label><select name="Currency" placeholder="" data-lcerrorcode="0" tabindex="0"
                                onchange="validField(this)" data-lcoldval="">
                                <option value="USD">USD</option>
                                <option value="EUR">EUR</option>
                                <option value="TRY">TRY</option>
                            </select>
                        </div>-->

                    <!--<div class="LcWidgetTopWrapper ClField-Phone lcFieldWrapper"><label class="LcMandatory"
                                for="Phone">Telefon Numaranız</label>
                            <div class="phoneWrapper"> <input onblur="validField(this)" onkeyup="validField(this,true)"
                                    type="text" autocomplete="off" name="PhoneCountryCode" class="CountryCode "
                                    placeholder="000" data-lcerrorcode="1010"
                                    data-lcvalidator="Regex:PhoneCountryCode,Min:1,Max:5" tabindex="0" value="0"><input
                                    onblur="validField(this)" onkeyup="validField(this,true)" type="text"
                                    autocomplete="off" class="" name="PhoneAreaCode" placeholder="000"
                                    data-lcerrorcode="1011" data-lcvalidator="Regex:NumbersOnly,Min:0,Max:4"
                                    tabindex="0" value="0"><input onblur="validField(this)"
                                    onkeyup="validField(this,true)" type="text" autocomplete="off" class="" name="Phone"
                                    placeholder="Telefon Numaranız" data-lcerrorcode="1012"
                                    data-lcvalidator="Regex:Telephone,Min:6,Max:15" tabindex="0" value=""></div>
                        </div>-->
                    <!--<div class="LcWidgetTopWrapper ClField-TermsAgreement lcFieldWrapper " style="display: none;">
                            <label class="checkboxItem TermsAgreement ">
                                <input onchange="validField(this)" type="checkbox" name="TermsAgreement"
                                    data-lcerrorcode="1013" data-lcvalidator="Regex:Checkbox,Min:0,Max:0" tabindex="0"
                                    checked="checked"><span for="TermsAgreement">GCM'den elektronik ileti almayı,
                                    kişisel verilerimin işlenmesini ve <a
                                        href="/sirket-profili/yasal-bildirimler/kullanim-kosullari/"
                                        target="_blank">kullanım koşullarını</a> kabul
                                    ediyorum.
                                </span>
                            </label>
                        </div>
                        <input onclick="sendWidgetForm(this,event)" class="Send-Submit btn btnSecondary formSend"
                            type="Submit" name="Send" value="ÜCRETSİZ DENEMEYE BAŞLA" tabindex="0"><input type="hidden"
                            class="lcField CityFromIP" name="CityFromIP" value="Podgorica"><input type="hidden"
                            class="lcField FormLogicHidden" name="FormLogicHidden"><input type="hidden"
                            class="lcField MarketingInfoHidden" name="MarketingInfoHidden"
                            value="isAppsInstall=false&amp;isMobile=false&amp;Device=PC&amp;ScreenRes=1536X864&amp;geo=Ip&amp;timeZone=-2&amp;timeZoneName=Europe/Podgorica&amp;wTrade=trade&amp;cid=GA1.1.1263673059.1754573299&amp;newdevice=true&amp;gsessionId=&amp;regulation=772400000"><input
                            type="hidden" class="lcField CountryCodeHidden" name="CountryCodeHidden" value="ME"><input
                            type="hidden" class="lcField LcRefHidden" name="LcRefHidden"><input type="hidden"
                            name="WidgetRequestId" value="69f295bd-b2fd-4901-a418-70c3ec39cde0"><input type="hidden"
                            name="LcExtraData">
                        <div class="clearFixWidget"></div>-->
                    <!--<form>-->
                    <!--<button type="button"
                            class="explainMessage" data-toggle="popover" title="Explain..">
                        </button>-->
                    <!--<div class="LcWidgetTopWrapper ClField-FirstName lcFieldWrapper">
                            <label class="LcMandatory" for="FirstName">Adınız</label><input onblur="validField(this)"
                                onkeyup="validField(this,true)" type="text" class="form-control " autocomplete="off"
                                id="FirstName" name="FirstName" placeholder="Adınız" data-lcerrorcode="1005"
                                data-lcvalidator="Regex:Text,Min:1,Max:50" tabindex="0" value="">
                        </div>
                        <div class="LcWidgetTopWrapper ClField-LastName lcFieldWrapper">
                            <label class="LcMandatory" for="LastName">Soyadınız</label><input onblur="validField(this)"
                                onkeyup="validField(this,true)" type="text" class="form-control " autocomplete="off"
                                id="LastName" name="LastName" placeholder="Soyadınız" data-lcerrorcode="1006"
                                data-lcvalidator="Regex:Text,Min:1,Max:50" tabindex="0" value="">
                        </div>
                        <div class="LcWidgetTopWrapper ClField-Email lcFieldWrapper"><label class="LcMandatory"
                                for="Email">E-posta</label><input onblur="validField(this)"
                                onkeyup="validField(this,true)" type="text" class="form-control " autocomplete="off"
                                id="Email" name="Email" placeholder="E-posta" data-lcerrorcode="1007"
                                data-lcvalidator="Regex:EmailDup,Min:4,Max:50" tabindex="0" value=""></div>
                        <div class="LcWidgetTopWrapper ClField-Password lcFieldWrapper">
                            <label class="LcMandatory" for="Password">Şifre</label>
                            <div style="display: inline-block; position: relative;" class="PassWordWrapper "><input
                                    onblur="validField(this)" onkeyup="validField(this,true)" type="password"
                                    autocomplete="off" name="Password" placeholder="Şifre" data-lcerrorcode="1008"
                                    data-lcvalidator="Regex:PasswordStrong,Min:8,Max:15" tabindex="0"><span
                                    style="display: none;" class="DemoAccountWidget-passwordToggle hidePassword"
                                    onclick="passwordToggle(this);"></span></div>
                        </div>
                        <div class="LcWidgetTopWrapper ClField-PasswordVerification lcFieldWrapper">
                            <label class="LcMandatory" for="PasswordVerification">Şifre
                                Doğrulaması</label>
                            <div style="display: inline-block; position: relative;" class="PassWordWrapper "><input
                                    onblur="validField(this)" onkeyup="validField(this,true)" type="password"
                                    autocomplete="off" name="PasswordVerification" placeholder="Şifre Doğrulaması"
                                    data-lcerrorcode="1009" data-lcvalidator="Regex:Match,Min:8,Max:15"
                                    tabindex="0"><span style="display: none;"
                                    class="DemoAccountWidget-passwordToggle hidePassword"
                                    onclick="passwordToggle(this);"></span></div>
                        </div>
                        <div class="LcWidgetTopWrapper ClField-TradePlatform lcFieldWrapper">
                            <label class="lcFieldLabel TradePlatform" for="TradePlatform">İşlem Platformu</label><select
                                name="TradePlatform" placeholder="" data-lcerrorcode="0" tabindex="0"
                                onchange="validField(this)" data-lcoldval="">
                                <option value="0">MetaTrader 5</option>
                            </select>
                        </div>-->
                    <!--<div class="LcWidgetTopWrapper ClField-Currency lcFieldWrapper">
                            <label class="lcFieldLabel Currency" for="Currency">Hesap Para
                                Birimi</label><select name="Currency" placeholder="" data-lcerrorcode="0" tabindex="0"
                                onchange="validField(this)" data-lcoldval="">
                                <option value="USD">USD</option>
                                <option value="EUR">EUR</option>
                                <option value="TRY">TRY</option>
                            </select>
                        </div>-->

                    <!--<div class="LcWidgetTopWrapper ClField-Phone lcFieldWrapper"><label class="LcMandatory"
                                for="Phone">Telefon Numaranız</label>
                            <div class="phoneWrapper"> <input onblur="validField(this)" onkeyup="validField(this,true)"
                                    type="text" autocomplete="off" name="PhoneCountryCode" class="CountryCode "
                                    placeholder="000" data-lcerrorcode="1010"
                                    data-lcvalidator="Regex:PhoneCountryCode,Min:1,Max:5" tabindex="0" value="0"><input
                                    onblur="validField(this)" onkeyup="validField(this,true)" type="text"
                                    autocomplete="off" class="" name="PhoneAreaCode" placeholder="000"
                                    data-lcerrorcode="1011" data-lcvalidator="Regex:NumbersOnly,Min:0,Max:4"
                                    tabindex="0" value="0"><input onblur="validField(this)"
                                    onkeyup="validField(this,true)" type="text" autocomplete="off" class="" name="Phone"
                                    placeholder="Telefon Numaranız" data-lcerrorcode="1012"
                                    data-lcvalidator="Regex:Telephone,Min:6,Max:15" tabindex="0" value=""></div>
                        </div>-->
                    <!--<div class="LcWidgetTopWrapper ClField-TermsAgreement lcFieldWrapper " style="display: none;">
                            <label class="checkboxItem TermsAgreement ">
                                <input onchange="validField(this)" type="checkbox" name="TermsAgreement"
                                    data-lcerrorcode="1013" data-lcvalidator="Regex:Checkbox,Min:0,Max:0" tabindex="0"
                                    checked="checked"><span for="TermsAgreement">GCM'den elektronik ileti almayı,
                                    kişisel verilerimin işlenmesini ve <a
                                        href="/sirket-profili/yasal-bildirimler/kullanim-kosullari/"
                                        target="_blank">kullanım koşullarını</a> kabul
                                    ediyorum.
                                </span>
                            </label>
                        </div>
                        <input onclick="sendWidgetForm(this,event)" class="Send-Submit btn btnSecondary formSend"
                            type="Submit" name="Send" value="ÜCRETSİZ DENEMEYE BAŞLA" tabindex="0"><input type="hidden"
                            class="lcField CityFromIP" name="CityFromIP" value="Podgorica"><input type="hidden"
                            class="lcField FormLogicHidden" name="FormLogicHidden"><input type="hidden"
                            class="lcField MarketingInfoHidden" name="MarketingInfoHidden"
                            value="isAppsInstall=false&amp;isMobile=false&amp;Device=PC&amp;ScreenRes=1536X864&amp;geo=Ip&amp;timeZone=-2&amp;timeZoneName=Europe/Podgorica&amp;wTrade=trade&amp;cid=GA1.1.1263673059.1754573299&amp;newdevice=true&amp;gsessionId=&amp;regulation=772400000"><input
                            type="hidden" class="lcField CountryCodeHidden" name="CountryCodeHidden" value="ME"><input
                            type="hidden" class="lcField LcRefHidden" name="LcRefHidden"><input type="hidden"
                            name="WidgetRequestId" value="69f295bd-b2fd-4901-a418-70c3ec39cde0"><input type="hidden"
                            name="LcExtraData">
                        <div class="clearFixWidget"></div>-->
                    <!--</form>-->
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


    <!-- Google Map Start -->
    <!--<div class="container-xxl py-5 px-0 wow fadeInUp" data-wow-delay="0.1s">
        <iframe class="w-100 mb-n2" style="height: 450px;"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd"
            frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    </div>-->
    <!-- Google Map End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
            <div class="col-md-6">
                    <h1 class="text-primary mb-4"><img class="img-fluid me-2" src="img/icon-1.png" alt=""
                            style="width: 80px;">Birikim Finans</h1>
                    <span><b>Risk Warning:</b> Trading in the Forex market involves a high level of risk and may not be
                        suitable for all
                        investors. Investors should assess their own risk tolerance and trade only with money they can
                        afford to lose. The Forex market is highly volatile, and while there is potential for profit,
                        significant losses can also occur. It is advised that investors conduct thorough research and
                        seek professional advice if necessary.<br><a font-size="14px">We do not offer services in
                            Turkey</a></span>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="mb-4">Get In Touch</h5>
                <p><i class="fa fa-map-marker-alt me-3"></i>123 Street, Rotterdam, Netherlands</p>
                <p><i class="fa fa-phone-alt me-3"></i>+31 6 8567 2247 - 0409 9381</p>
                    <p><i class="fa fa-envelope me-3"></i>info@example.com</p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="mb-4">Our Services</h5>
                    <a class="btn btn-link">Currency Wallet</a>
                    <a class="btn btn-link">Currency Transaction</a>
                    <a class="btn btn-link">Bitcoin Investment</a>
                    <a class="btn btn-link">Token Sale</a>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="mb-4">Quick Links</h5>
                    <a class="btn btn-link" href="about.php">About Us</a>
                    <a class="btn btn-link" href="contact.php">Contact Us</a>
                    <a class="btn btn-link" href="service.php">Our Services</a>
                    <!--<a class="btn btn-link" href="">Terms & Condition</a>-->
                </div>
            </div>
        </div>
        <div class="container-fluid copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a href="#">Birikim Finans</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                        <!-- Designed By <a href="https://htmlcodex.com">HTML Codex</a>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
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

    <script>
        // Şifre kutucuklarında kopyalama, kesme, yapıştırma ve sağ tık menüsünü tamamen engelle
        function blockCopyCutPasteContext(input) {
            input.addEventListener('copy', function (e) { e.preventDefault(); });
            input.addEventListener('cut', function (e) { e.preventDefault(); });
            input.addEventListener('paste', function (e) { e.preventDefault(); });
            input.addEventListener('contextmenu', function (e) { e.preventDefault(); });
        }
        document.addEventListener('DOMContentLoaded', function () {
            var passInputs = [
                document.getElementById('cpassword'),
                document.getElementById('c2password'),
                document.getElementById('password') // Header'daki şifre inputu
            ];
            passInputs.forEach(function (input) {
                if (input) blockCopyCutPasteContext(input);
            });
        });
        const form = document.querySelector("form");
        const pass1 = document.getElementById("cpassword");
        const pass2 = document.getElementById("c2password");
        const emailInput = document.getElementById("email");
        const nameInput = document.getElementById("name");
        const surnameInput = document.getElementById("surname");
        const strengthMsg = document.getElementById("password-strength-msg");
        const phoneInput = document.getElementById("numberr");
        // Email format validation: must be like user@domain.com or user@domain.com.tr etc.
        function isValidEmail(email) {
            // Accepts emails like user@domain.com, user@domain.com.tr, user@domain.tr, etc.
            // Disallows emails without @ or without a valid TLD
            // TLD must be at least 2 chars, can be .com, .net, .org, .tr, .com.tr, etc.
            const emailRegex = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}(\.[A-Za-z]{2,})?$/;
            return emailRegex.test(email);
        }

        // Check for common domain typos in all major providers
        function hasCommonDomainTypo(email) {
            if (!email.includes('@')) return false;
            const domain = email.split('@')[1].toLowerCase();
            // List of common correct domains
            const correctDomains = [
                'hotmail.com', 'hotmail.com.tr', 'hotmail.tr',
                'outlook.com', 'outlook.com.tr', 'outlook.tr',
                'gmail.com', 'gmail.com.tr', 'gmail.tr',
                'yahoo.com', 'yahoo.com.tr', 'yahoo.tr',
                'icloud.com', 'icloud.com.tr', 'icloud.tr',
                'protonmail.com', 'protonmail.com.tr', 'protonmail.tr',
                'mail.com', 'mail.com.tr', 'mail.tr',
                'aol.com', 'aol.com.tr', 'aol.tr',
                'msn.com', 'msn.com.tr', 'msn.tr',
                'live.com', 'live.com.tr', 'live.tr',
                'gmx.com', 'gmx.com.tr', 'gmx.tr'
            ];
            // List of common typos for all major providers
            const typoPatterns = [
                // Hotmail
                /hotmial\./, /hotmai\./, /hotmaill\./, /hotmal\./, /hotmil\./, /hotmaul\./, /hotmaıl\./,
                // Outlook
                /outlok\./, /outllok\./, /outllook\./, /outloook\./, /outloook\./, /outluk\./, /outlluk\./,
                // Gmail
                /gmai\./, /gmal\./, /gmaill\./, /gmaik\./, /gmaıl\./, /gmial\./, /gmaul\./, /gmaio\./,
                // Yahoo
                /yaho\./, /yhaoo\./, /yhoo\./, /yahoho\./, /yahoio\./, /yahho\./, /yahoocom\./,
                // Icloud
                /iclod\./, /icoud\./, /icluod\./, /icloid\./, /iclloud\./, /iclaud\./,
                // Protonmail
                /protonmil\./, /protonmaill\./, /protonmaıl\./, /protonmai\./, /protonmial\./,
                // Mail.com
                /maill\./, /maıl\./, /mial\./, /mailc\./, /mailcom\./,
                // AOL
                /aoll\./, /aolc\./, /aolcom\./, /aolc\./,
                // GMX
                /gmxk\./, /gmxcom\./, /gmxmail\./, /gmxmial\./,
                // MSN
                /msnn\./, /msnm\./, /msncom\./, /msnmail\./,
                // Live
                /lve\./, /liv\./, /livee\./, /livemail\./, /livemial\./
            ];
            // If domain is a typo
            for (let typo of typoPatterns) {
                if (typo.test(domain)) return true;
            }
            // If domain is close to a major provider but not exact
            const providers = ['hotmail', 'outlook', 'gmail', 'yahoo', 'icloud', 'protonmail', 'mail', 'aol', 'msn', 'live', 'gmx'];
            for (let provider of providers) {
                if (domain.includes(provider) && !correctDomains.includes(domain)) {
                    return true;
                }
            }
            return false;
        }

        function showEmailError() {
            if (!emailInput) return;
            let errorElem = document.getElementById("email-error-msg");
            if (!errorElem) {
                errorElem = document.createElement("div");
                errorElem.id = "email-error-msg";
                errorElem.style.fontSize = "0.9em";
                errorElem.style.position = "absolute";
                errorElem.style.left = "0";
                errorElem.style.top = "100%";
                errorElem.style.zIndex = "10";
                // Yüksekliği telefon uyarı mesajı ile aynı yap
                errorElem.style.minHeight = "22px";
                errorElem.style.display = "block";
                emailInput.parentNode.appendChild(errorElem);
            } else {
                // Yüksekliği her durumda koru
                errorElem.style.minHeight = "22px";
                errorElem.style.display = "block";
            }
            // Always reset color and error class
            errorElem.style.color = "#dc3545";
            emailInput.classList.remove("input-error");
            if (emailInput.value.length === 0) {
                errorElem.textContent = "Please enter your email address.";
                emailInput.classList.add("input-error");
            } else if (!isValidEmail(emailInput.value)) {
                errorElem.textContent = "Please enter a valid email (e.g., user@hotmail.com or user@domain.com.tr)";
                emailInput.classList.add("input-error");
            } else if (hasCommonDomainTypo(emailInput.value)) {
                errorElem.textContent = "Email domain looks mistyped (e.g., gmail.com, hotmail.com, outlook.com, etc.). Please check your email address.";
                emailInput.classList.add("input-error");
            } else {
                errorElem.textContent = "";
                emailInput.classList.remove("input-error");
            }
        }

        function checkPasswordStrength(pw) {
            const minLength = 8;
            const hasUpper = /[A-Z]/.test(pw);
            const hasLower = /[a-z]/.test(pw);
            const hasNumber = /[0-9]/.test(pw);
            const hasSpecial = /[^A-Za-z0-9]/.test(pw);
            let msg = [];
            if (pw.length < minLength) msg.push("At least 8 characters");
            if (!hasUpper) msg.push("At least 1 uppercase letter");
            if (!hasLower) msg.push("At least 1 lowercase letter");
            if (!hasNumber) msg.push("At least 1 number");
            if (!hasSpecial) msg.push("At least 1 special character");
            return msg;
        }

        function showStrengthMessage() {
            const pw = pass1.value;
            const msgArr = checkPasswordStrength(pw);
            // Always reset color and error class
            strengthMsg.style.color = "#dc3545";
            pass1.classList.remove("input-error");
            if (pw.length === 0) {
                strengthMsg.textContent = "Please Enter Your Password.";
                pass1.classList.add("input-error");
            } else if (msgArr.length > 0) {
                strengthMsg.textContent = "Password must have: " + msgArr.join(", ");
                pass1.classList.add("input-error");
            } else {
                strengthMsg.textContent = "Strong password";
                strengthMsg.style.color = "#28a745";
                pass1.classList.remove("input-error");
            }
        }

        function checkPasswords() {
            let valid = true;
            // Şifre gücü kontrolü
            const msgArr = checkPasswordStrength(pass1.value);
            if (msgArr.length > 0 || pass1.value.length === 0) {
                pass1.classList.add("input-error");
                valid = false;
            } else {
                pass1.classList.remove("input-error");
            }
            // Şifre eşleşme kontrolü
            if (pass2.value.length === 0 || pass1.value !== pass2.value) {
                pass2.classList.add("input-error");
                valid = false;
            } else {
                pass2.classList.remove("input-error");
            }
            return valid;
        }

        function checkEmail() {
            if (!emailInput) return false;
            showEmailError();
            // If empty or invalid or typo, return false
            if (
                emailInput.value.length === 0 ||
                !isValidEmail(emailInput.value) ||
                hasCommonDomainTypo(emailInput.value)
            ) {
                return false;
            }
            return true;
        }

        pass1.addEventListener("input", function () {
            showStrengthMessage();
            checkPasswords();
        });
        pass2.addEventListener("input", checkPasswords);
        if (emailInput) {
            emailInput.addEventListener("input", function () {
                showEmailError();
            });
            emailInput.addEventListener("blur", function () {
                showEmailError();
            });
        }
        if (nameInput) {
            nameInput.addEventListener("input", function () {
                if (nameInput.value.trim() === "") {
                    nameInput.classList.add("input-error");
                } else {
                    nameInput.classList.remove("input-error");
                }
            });
        }
        if (surnameInput) {
            surnameInput.addEventListener("input", function () {
                if (surnameInput.value.trim() === "") {
                    surnameInput.classList.add("input-error");
                } else {
                    surnameInput.classList.remove("input-error");
                }
            });
        }

        function checkRequiredFields() {
            let allValid = true;
            // Name
            if (!nameInput || nameInput.value.trim() === "") {
                nameInput.classList.add("input-error");
                // Show error message for name if needed (optional)
                let nameError = document.getElementById("name-error-msg");
                if (!nameError) {
                    nameError = document.createElement("div");
                    nameError.id = "name-error-msg";
                    nameError.style.fontSize = "0.9em";
                    nameError.style.position = "absolute";
                    nameError.style.left = "0";
                    nameError.style.top = "100%";
                    nameError.style.zIndex = "10";
                    nameInput.parentNode.appendChild(nameError);
                }
                nameError.style.color = "#dc3545";
                nameError.textContent = "Please fill in this field.";
                allValid = false;
            } else {
                nameInput.classList.remove("input-error");
                let nameError = document.getElementById("name-error-msg");
                if (nameError) nameError.textContent = "";
            }
            // Surname
            if (!surnameInput || surnameInput.value.trim() === "") {
                surnameInput.classList.add("input-error");
                let surnameError = document.getElementById("surname-error-msg");
                if (!surnameError) {
                    surnameError = document.createElement("div");
                    surnameError.id = "surname-error-msg";
                    surnameError.style.fontSize = "0.9em";
                    surnameError.style.position = "absolute";
                    surnameError.style.left = "0";
                    surnameError.style.top = "100%";
                    surnameError.style.zIndex = "10";
                    surnameInput.parentNode.appendChild(surnameError);
                }
                surnameError.style.color = "#dc3545";
                surnameError.textContent = "Please fill in this field.";
                allValid = false;
            } else {
                surnameInput.classList.remove("input-error");
                let surnameError = document.getElementById("surname-error-msg");
                if (surnameError) surnameError.textContent = "";
            }
            // Email
            if (!checkEmail()) {
                allValid = false;
            }
            // Phone number (required)
            if (!phoneInput || phoneInput.value.trim() === "") {
                phoneInput.classList.add("input-error");
                let phoneError = document.getElementById("phone-error-msg");
                if (!phoneError) {
                    phoneError = document.createElement("div");
                    phoneError.id = "phone-error-msg";
                    phoneError.style.fontSize = "0.9em";
                    phoneError.style.position = "absolute";
                    phoneError.style.left = "0";
                    phoneError.style.top = "100%";
                    phoneError.style.zIndex = "10";
                    phoneInput.parentNode.appendChild(phoneError);
                }
                phoneError.style.color = "#dc3545";
                phoneError.textContent = "Please fill in this field.";
                allValid = false;
            } else {
                phoneInput.classList.remove("input-error");
                let phoneError = document.getElementById("phone-error-msg");
                if (phoneError) phoneError.textContent = "";
            }
            // Passwords
            if (!checkPasswords()) {
                allValid = false;
            }
            return allValid;
        }

        form.addEventListener("submit", function (e) {
            showStrengthMessage();
            let allValid = checkRequiredFields();
            if (!allValid) {
                e.preventDefault();
            }
        });
    </script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script>
        // Country code mapping for phone dropdown
        var countryPhoneCodes = {
            "AF": "93",
            "AX": "358",
            "AL": "355",
            "DZ": "213",
            "AS": "1",
            "AD": "376",
            "AO": "244",
            "AI": "1",
            "AQ": "672",
            "AG": "1",
            "AR": "54",
            "AM": "374",
            "AW": "297",
            "AU": "61",
            "AT": "43",
            "AZ": "994",
            "BS": "1",
            "BH": "973",
            "BD": "880",
            "BB": "1",
            "BY": "375",
            "BE": "32",
            "BZ": "501",
            "BJ": "229",
            "BM": "1",
            "BT": "975",
            "BO": "591",
            "BA": "387",
            "BW": "267",
            "BV": "47",
            "BR": "55",
            "IO": "246",
            "BN": "673",
            "BG": "359",
            "BF": "226",
            "BI": "257",
            "KH": "855",
            "CM": "237",
            "CA": "1",
            "CV": "238",
            "KY": "1",
            "CF": "236",
            "TD": "235",
            "CL": "56",
            "CN": "86",
            "CX": "61",
            "CC": "61",
            "CO": "57",
            "KM": "269",
            "CG": "242",
            "CD": "243",
            "CK": "682",
            "CR": "506",
            "CI": "225",
            "HR": "385",
            "CU": "53",
            "CY": "357",
            "CZ": "420",
            "DK": "45",
            "DJ": "253",
            "DM": "1",
            "DO": "1",
            "EC": "593",
            "EG": "20",
            "SV": "503",
            "GQ": "240",
            "ER": "291",
            "EE": "372",
            "ET": "251",
            "FK": "500",
            "FO": "298",
            "FJ": "679",
            "FI": "358",
            "FR": "33",
            "GF": "594",
            "PF": "689",
            "TF": "262",
            "GA": "241",
            "GM": "220",
            "GE": "995",
            "DE": "49",
            "GH": "233",
            "GI": "350",
            "GR": "30",
            "GL": "299",
            "GD": "1",
            "GP": "590",
            "GU": "1",
            "GT": "502",
            "GG": "44",
            "GN": "224",
            "GW": "245",
            "GY": "592",
            "HT": "509",
            "HM": "672",
            "VA": "39",
            "HN": "504",
            "HK": "852",
            "HU": "36",
            "IS": "354",
            "IN": "91",
            "ID": "62",
            "IR": "98",
            "IQ": "964",
            "IE": "353",
            "IM": "44",
            "IL": "972",
            "IT": "39",
            "JM": "1",
            "JP": "81",
            "JE": "44",
            "JO": "962",
            "KZ": "7",
            "KE": "254",
            "KI": "686",
            "KP": "850",
            "KR": "82",
            "KW": "965",
            "KG": "996",
            "LA": "856",
            "LV": "371",
            "LB": "961",
            "LS": "266",
            "LR": "231",
            "LY": "218",
            "LI": "423",
            "LT": "370",
            "LU": "352",
            "MO": "853",
            "MK": "389",
            "MG": "261",
            "MW": "265",
            "MY": "60",
            "MV": "960",
            "ML": "223",
            "MT": "356",
            "MH": "692",
            "MQ": "596",
            "MR": "222",
            "MU": "230",
            "YT": "262",
            "MX": "52",
            "FM": "691",
            "MD": "373",
            "MC": "377",
            "MN": "976",
            "ME": "382",
            "MS": "1",
            "MA": "212",
            "MZ": "258",
            "MM": "95",
            "NA": "264",
            "NR": "674",
            "NP": "977",
            "NL": "31",
            "AN": "599",
            "NC": "687",
            "NZ": "64",
            "NI": "505",
            "NE": "227",
            "NG": "234",
            "NU": "683",
            "NF": "672",
            "MP": "1",
            "NO": "47",
            "OM": "968",
            "PK": "92",
            "PW": "680",
            "PS": "970",
            "PA": "507",
            "PG": "675",
            "PY": "595",
            "PE": "51",
            "PH": "63",
            "PN": "64",
            "PL": "48",
            "PT": "351",
            "PR": "1",
            "QA": "974",
            "RE": "262",
            "RO": "40",
            "RU": "7",
            "RW": "250",
            "SH": "290",
            "KN": "1",
            "LC": "1",
            "PM": "508",
            "VC": "1",
            "WS": "685",
            "SM": "378",
            "ST": "239",
            "SA": "966",
            "SN": "221",
            "CS": "381",
            "SC": "248",
            "SL": "232",
            "SG": "65",
            "SK": "421",
            "SI": "386",
            "SB": "677",
            "SO": "252",
            "ZA": "27",
            "GS": "500",
            "ES": "34",
            "LK": "94",
            "SD": "249",
            "SR": "597",
            "SJ": "47",
            "SZ": "268",
            "SE": "46",
            "CH": "41",
            "SY": "963",
            "TW": "886",
            "TJ": "992",
            "TZ": "255",
            "TH": "66",
            "TL": "670",
            "TG": "228",
            "TK": "690",
            "TO": "676",
            "TT": "1",
            "TN": "216",
            "TR": "90",
            "TM": "993",
            "TC": "1",
            "TV": "688",
            "UG": "256",
            "UA": "380",
            "AE": "971",
            "GB": "44",
            "US": "1",
            "UM": "1",
            "UY": "598",
            "UZ": "998",
            "VU": "678",
            "VE": "58",
            "VN": "84",
            "VG": "1",
            "VI": "1",
            "WF": "681",
            "EH": "212",
            "YE": "967",
            "ZM": "260",
            "ZW": "263"
        };

        fetch("https://ipapi.co/json/")
            .then(response => response.json())
            .then(data => {
                if (data && data.country) {
                    var countrySelect = document.getElementById("country");
                    var codeSelect = document.getElementById("country_code");
                    // Country dropdown
                    if (countrySelect) {
                        for (var i = 0; i < countrySelect.options.length; i++) {
                            var val = countrySelect.options[i].value;
                            if (val.length === 2 && val.toUpperCase() === data.country.toUpperCase()) {
                                countrySelect.selectedIndex = i;
                                break;
                            }
                        }
                    }
                    // Country code dropdown
                    if (codeSelect && countryPhoneCodes[data.country.toUpperCase()]) {
                        var code = countryPhoneCodes[data.country.toUpperCase()];
                        for (var j = 0; j < codeSelect.options.length; j++) {
                            if (codeSelect.options[j].value === code) {
                                codeSelect.selectedIndex = j;
                                break;
                            }
                        }
                    }
                }
            });
    </script>
</body>

</html>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const danismanSelect = document.getElementById("danisman");
    const searchInput = document.getElementById("danisman-search");
    const searchBtn = document.getElementById("show-danisman-search");

    // Arama butonuna tıklayınca arama kutusu açılır ve select gizlenir
    searchBtn.addEventListener("click", function (e) {
        e.preventDefault();
        searchInput.style.display = "block";
        danismanSelect.size = danismanSelect.options.length > 8 ? 8 : danismanSelect.options.length; // Açılır listeyi büyüt
        danismanSelect.style.position = "absolute";
        danismanSelect.style.top = "58px";
        danismanSelect.style.left = "0";
        danismanSelect.style.width = "100%";
        danismanSelect.style.zIndex = "9";
        danismanSelect.style.display = "block";
        searchInput.focus();
    });

    // Arama kutusundan çıkınca select'i eski haline getir
    searchInput.addEventListener("blur", function () {
        setTimeout(function() {
            searchInput.style.display = "none";
            danismanSelect.size = 1;
            danismanSelect.style.position = "";
            danismanSelect.style.top = "";
            danismanSelect.style.left = "";
            danismanSelect.style.width = "";
            danismanSelect.style.zIndex = "";
            danismanSelect.style.display = "";
        }, 200); // Seçim için kısa gecikme
    });

    // Arama kutusunda yazınca filtrele
    searchInput.addEventListener("input", function () {
        const filter = searchInput.value.toLowerCase();
        for (let i = 0; i < danismanSelect.options.length; i++) {
            const opt = danismanSelect.options[i];
            if (i === 0) { // "Select your advisor" her zaman görünür
                opt.style.display = "";
                continue;
            }
            const text = opt.text.toLowerCase();
            opt.style.display = text.includes(filter) ? "" : "none";
        }
    });

    // Seçim yapılınca arama kutusu kapanır
    danismanSelect.addEventListener("change", function () {
        searchInput.style.display = "none";
        danismanSelect.size = 1;
        danismanSelect.style.position = "";
        danismanSelect.style.top = "";
        danismanSelect.style.left = "";
        danismanSelect.style.width = "";
        danismanSelect.style.zIndex = "";
        danismanSelect.style.display = "";
    });
});
</script>
