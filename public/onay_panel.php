<?php
session_start();

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

include 'dp.php';

/**
 * dp.php içinde $pdo yoksa, doğru veritabanı ve kullanıcıyla PDO aç.
 */
if (!isset($pdo) || !$pdo) {
    try {
        $pdo = new PDO(
            "mysql:host=127.0.0.1;dbname=birikimglobal;charset=utf8mb4",
            "bg_user",
            "YeniSifre123!",
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (Throwable $e) {
        http_response_code(500);
        die("DB bağlantı hatası: " . htmlspecialchars($e->getMessage()));
    }
}

if (!isset($_SESSION['admin_login'])) {
    header("Location: signup.php");
    exit;
}

/**
 * Durum güncelleme (onayla / reddet / gonderildi)
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['onay_id'], $_POST['action'])) {
    $onay_id = (int)$_POST['onay_id'];
    $action  = $_POST['action'];

    if     ($action === 'onayla')     { $durum = 'onaylandi'; }
    elseif ($action === 'reddet')     { $durum = 'reddedildi'; }
    elseif ($action === 'gonderildi') { $durum = 'gonderildi'; }
    else                              { $durum = 'bekliyor'; }

    $update = $pdo->prepare("UPDATE onaylar SET onay_durumu = ? WHERE id = ?");
    $update->execute([$durum, $onay_id]);
}

/**
 * AJAX isteği ise sadece tablo HTML döndür
 */
if (isset($_GET['ajax'])) {
    // dp.php zaten include edildi, $pdo hazır
    $onaylar = $pdo->query("SELECT * FROM onaylar ORDER BY id DESC")->fetchAll();

    $bekleyenler   = [];
    $onaylananlar  = [];
    $reddedilenler = [];
    $gonderilenler = [];

    foreach ($onaylar as $o) {
        if     ($o['onay_durumu'] === 'onaylandi')  $onaylananlar[]  = $o;
        elseif ($o['onay_durumu'] === 'reddedildi') $reddedilenler[] = $o;
        elseif ($o['onay_durumu'] === 'gonderildi') $gonderilenler[] = $o;
        else                                         $bekleyenler[]   = $o;
    }
    ?>
    <!-- Bekleyenler -->
    <div class="scroll-table-wrapper" id="scroll-bekleyenler">
        <table class="scroll-table">
            <thead>
                <tr>
                    <th>#</th>
                    <?php if (!empty($bekleyenler)): foreach(array_keys($bekleyenler[0]) as $col): ?>
                        <?php if($col !== 'id' && $col !== 'onay_durumu'): ?><th><?= htmlspecialchars($col) ?></th><?php endif; ?>
                    <?php endforeach; endif; ?>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($bekleyenler) > 0): ?>
                <?php foreach ($bekleyenler as $i => $o): ?>
                <tr class="bekliyor" data-danisman="<?= htmlspecialchars($o['danismani'] ?? '') ?>">
                    <td><?= $i+1 ?></td>
                    <?php foreach($o as $col=>$val): if($col !== 'id' && $col !== 'onay_durumu'): ?>
                        <td><?= htmlspecialchars((string)$val) ?></td>
                    <?php endif; endforeach; ?>
                    <td><span class="badge bg-warning text-dark">Bekliyor</span></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="onay_id" value="<?= (int)$o['id'] ?>">
                            <button type="submit" name="action" value="onayla" class="btn btn-onay btn-sm">Onayla</button>
                            <button type="submit" name="action" value="reddet" class="btn btn-red btn-sm">Reddet</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="100" style="text-align:center;color:#888;">Bekleyen onay yok.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Onaylananlar -->
    <h3 style="color:#28a745;margin-top:40px;">Onaylananlar</h3>
    <div class="scroll-table-wrapper" id="scroll-onaylananlar">
        <table class="scroll-table">
            <thead>
                <tr>
                    <th>#</th>
                    <?php if (!empty($onaylananlar)): foreach(array_keys($onaylananlar[0]) as $col): ?>
                        <?php if($col !== 'id' && $col !== 'onay_durumu'): ?><th><?= htmlspecialchars($col) ?></th><?php endif; ?>
                    <?php endforeach; endif; ?>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($onaylananlar) > 0): ?>
                <?php foreach ($onaylananlar as $i => $o): ?>
                <tr class="onaylandi">
                    <td><?= $i+1 ?></td>
                    <?php foreach($o as $col=>$val): if($col !== 'id' && $col !== 'onay_durumu'): ?>
                        <td><?= htmlspecialchars((string)$val) ?></td>
                    <?php endif; endforeach; ?>
                    <td><span class="badge bg-success">Onaylandı</span></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="onay_id" value="<?= (int)$o['id'] ?>">
                            <button type="submit" name="action" value="gonderildi" class="btn btn-gonderildi btn-sm">Gönderildi</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="100" style="text-align:center;color:#888;">Onaylanmış kayıt yok.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Gönderilenler -->
    <h3 style="color:#007bff;margin-top:40px;">Gönderim Yapılan Kullanıcılar</h3>
    <div class="scroll-table-wrapper" id="scroll-gonderilenler">
        <table class="scroll-table">
            <thead>
                <tr>
                    <th>#</th>
                    <?php if (!empty($gonderilenler)): foreach(array_keys($gonderilenler[0]) as $col): ?>
                        <?php if($col !== 'id' && $col !== 'onay_durumu'): ?><th><?= htmlspecialchars($col) ?></th><?php endif; ?>
                    <?php endforeach; endif; ?>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($gonderilenler) > 0): ?>
                <?php foreach ($gonderilenler as $i => $o): ?>
                <tr class="gonderildi">
                    <td><?= $i+1 ?></td>
                    <?php foreach($o as $col=>$val): if($col !== 'id' && $col !== 'onay_durumu'): ?>
                        <td><?= htmlspecialchars((string)$val) ?></td>
                    <?php endif; endforeach; ?>
                    <td><span class="badge bg-primary">Gönderildi</span></td>
                    <td><!-- buton yok --></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="100" style="text-align:center;color:#888;">Gönderim yapılan kullanıcı yok.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Reddedilenler -->
    <h3 style="color:#dc3545;margin-top:40px;">Reddedilenler</h3>
    <div class="scroll-table-wrapper" id="scroll-reddedilenler">
        <table class="scroll-table">
            <thead>
                <tr>
                    <th>#</th>
                    <?php if (!empty($reddedilenler)): foreach(array_keys($reddedilenler[0]) as $col): ?>
                        <?php if($col !== 'id' && $col !== 'onay_durumu'): ?><th><?= htmlspecialchars($col) ?></th><?php endif; ?>
                    <?php endforeach; endif; ?>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($reddedilenler) > 0): ?>
                <?php foreach ($reddedilenler as $i => $o): ?>
                <tr class="reddedildi">
                    <td><?= $i+1 ?></td>
                    <?php foreach($o as $col=>$val): if($col !== 'id' && $col !== 'onay_durumu'): ?>
                        <td><?= htmlspecialchars((string)$val) ?></td>
                    <?php endif; endforeach; ?>
                    <td><span class="badge bg-danger">Reddedildi</span></td>
                    <td><!-- buton yok --></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="100" style="text-align:center;color:#888;">Reddedilmiş kayıt yok.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <link rel="icon" href="img/icon-1.png" type="image/png" width="80px">
    <title>Onay Paneli</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #e3f0ff; }
        .scroll-table-wrapper {
            max-height: 400px; overflow-y: auto; margin-top: 30px;
            border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,.07); background: #fff;
        }
        .scroll-table { width: 100%; border-collapse: collapse; min-width: 800px; }
        .scroll-table th, .scroll-table td { padding: 10px 12px; border-bottom: 1px solid #eee; text-align: left; font-size: 15px; }
        .scroll-table th { background: #f5f7fa; position: sticky; top: 0; z-index: 2; }
        .scroll-table tr.bekliyor   { background: #fffbe6; }
        .scroll-table tr.onaylandi  { background: #e6ffed; }
        .scroll-table tr.reddedildi { background: #ffeaea; }
        .scroll-table tr.gonderildi { background: #e6f7ff; }
        .btn-onay { background: #28a745; color: #fff; }
        .btn-red  { background: #dc3545; color: #fff; }
        .btn-gonderildi { background: #007bff; color: #fff; }
        .btn-onay:disabled, .btn-red:disabled, .btn-gonderildi:disabled { opacity: .6; }
        .panel-title { font-size: 2rem; color: #0d1b4c; margin: 30px 0 20px; text-align: center; }
        .navbar { margin-bottom: 0; }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        var lastScroll = 0;
        function tabloGuncelle() {
            lastScroll = $('#scroll-bekleyenler').scrollTop();
            $.get(window.location.pathname + '?ajax=1', function (html) {
                $('#tablo-alani').html(html);
                $('#scroll-bekleyenler').scrollTop(lastScroll);
                var danismanFilter = localStorage.getItem('bekleyenDanismanFilter') || "all";
                setDanismanFilter(danismanFilter);
            });
        }
        setInterval(tabloGuncelle, 1000);

        function setDanismanFilter(danisman) {
            localStorage.setItem('bekleyenDanismanFilter', danisman);
            if (danisman === "all") {
                $('#scroll-bekleyenler tbody tr').show();
            } else {
                $('#scroll-bekleyenler tbody tr').hide();
                $('#scroll-bekleyenler tbody tr[data-danisman="' + danisman + '"]').show();
            }
            $('.danisman-btn').removeClass('active');
            $('.danisman-btn[data-danisman="' + danisman + '"]').addClass('active');
        }

        $(document).ready(function () {
            $(document).off('click', '.danisman-btn').on('click', '.danisman-btn', function () {
                var danisman = $(this).data('danisman');
                setDanismanFilter(danisman);
            });
            var danismanFilter = localStorage.getItem('bekleyenDanismanFilter') || "all";
            setDanismanFilter(danismanFilter);
            tabloGuncelle();
        });
    </script>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0 px-4 px-lg-5">
        <a href="#" class="navbar-brand d-flex align-items-center">
            <h2 class="m-0 text-primary">
                <img class="img-fluid me-2" src="img/icon-1.png" alt="" style="width: 80px;">Birikim Finans
            </h2>
        </a>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="d-lg-inline-flex align-items-center navbar-nav ms-auto py-4 py-lg-0">
                <form method="post" action="" class="d-lg-inline-flex align-items-center navbar-nav">
                    <button class="btn btn-primary py-2 px-4 ms-3" type="submit" name="logout">Çıkış Yap</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="panel-title">Onay Paneli</h1>

        <?php
        // İlk yüklemede bekleyenlerden danışman isimlerini çıkar (AJAX dışında)
        $onaylar = $pdo->query("SELECT * FROM onaylar WHERE onay_durumu = 'bekliyor' ORDER BY id DESC")->fetchAll();
        $danismanlar = [];
        foreach ($onaylar as $talep) {
            if (!in_array($talep['danismani'], $danismanlar, true)) {
                $danismanlar[] = $talep['danismani'];
            }
        }
        ?>
        <div style="margin-bottom:20px;">
            <?php foreach ($danismanlar as $danisman): ?>
                <button
                    class="btn btn-outline-warning btn-sm danisman-btn"
                    data-danisman="<?= htmlspecialchars((string)$danisman) ?>"
                    style="margin-right:8px; margin-bottom:5px;">
                    <?= htmlspecialchars((string)$danisman) ?>
                </button>
            <?php endforeach; ?>
            <button class="btn btn-outline-secondary btn-sm danisman-btn" data-danisman="all">Tümü</button>
        </div>

        <div id="tablo-alani"><!-- Tablolar AJAX ile yüklenecek --></div>
    </div>
</body>
</html>
