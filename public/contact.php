<?php
require __DIR__ . '/api/datafeed/_env.php';
$groqKey = envv('GROQ_API_KEY', '');
if ($groqKey === '') {
  http_response_code(500);
  echo "Missing GROQ_API_KEY";
  exit;
}
$GROQ_API_KEY = $groqKey;
$GROQ_API_URL = "https://api.groq.com/openai/v1/chat/completions";
$MODEL        = "meta-llama/llama-4-scout-17b-16e-instruct";
// Kurumsal kısa metin (kurum beyanı)
$BF_COPY = "According to the company statement, Birikim Finans stands out as a financial institution with global reliability, transparent transaction principles, and a customer-oriented support approach. It emphasizes that it operates under license and supervision, follows international security standards, and maintains transparent fee policies. Compared to other institutions, it differentiates itself with educational content, a risk management culture, and fast support channels.

In addition, Birikim Finans offers multilingual support, personalized investment guidance, and real-time market insights to empower its users. The platform is designed with user experience in mind, featuring intuitive interfaces and mobile-friendly access. It regularly updates its infrastructure to meet evolving financial technologies and complies with global regulatory frameworks.

The company also prioritizes financial literacy, providing webinars, tutorials, and expert analysis to help users make informed decisions. With a commitment to ethical finance and long-term client success, Birikim Finans positions itself not just as a service provider, but as a trusted financial partner.

By delivering real-time market insights, Birikim Finans enables users to stay ahead of global financial trends and act with confidence. Its dedication to financial literacy ensures that every investor, regardless of experience level, can grow their knowledge and make strategic decisions. The company’s ethical approach and focus on sustainable success reflect its mission to build lasting relationships based on trust and transparency.

Furthermore, Birikim Finans supports responsible investing, encourages informed risk-taking, and promotes a culture of continuous learning. It provides access to up-to-date financial news, interactive dashboards, and personalized alerts, helping users navigate volatile markets with clarity. The institution’s proactive support team and educational resources make it a reliable companion for both novice and experienced investors.";

// ---- Yardımcılar ----
function text_norm($t) {
    return mb_strtolower(trim($t), 'UTF-8');
}

function is_forex_related($text) {
    $t = text_norm($text);
    $keywords = [
        // Forex terimleri
        'forex', 'fx', 'döviz', 'kur', 'parite', 'paritesi', 'pip', 'lot', 'spread', 'swap', 'kaldıraç', 'marjin', 'margin',
        'broker', 'mt5', 'cfd', 'hesap', 'emir', 'order', 'stop loss', 'take profit', 'sl', 'tp',
        'eurusd', 'usdjpy', 'gbpusd', 'xauusd', 'xagusd', 'audusd', 'nzdusd', 'usdcad', 'usdchf', 'eurgbp', 'eurjpy',
        'teknik analiz', 'temel analiz', 'fundamental', 'indikatör', 'indicator', 'fibonacci', 'rsi', 'macd', 'bollinger', 'ichimoku',
        'destek', 'direnç', 'trend', 'kanal', 'hedge', 'risk yönetimi', 'pozisyon', 'pozisyon boyutu', 'position sizing',
        // 1. Döviz Pariteleri
        'eurusd', 'usdjpy', 'gbpusd', 'audusd', 'usdcad', 'usdchf', 'nzdusd', 'eurgbp', 'eurjpy', 'gbpjpy', 'audjpy', 'euraud', 'eurcad', 'eurchf', 'gbpaud', 'gbpcad', 'gbpchf', 'audcad', 'audchf', 'nzdjpy', 'nzdchf', 'nzdusd',
        // Döviz Paritelerinin halk arasında bilinen isimleri
        'euro dolar', 'dolar yen', 'sterlin dolar', 'avustralya doları usd', 'kanada doları usd', 'isviçre frangı usd', 'yenizeland doları usd', 'euro sterlin', 'euro yen', 'sterlin yen', 'avustralya yen', 'euro avustralya', 'euro kanada', 'euro frang', 'sterlin avustralya', 'sterlin kanada', 'sterlin frang', 'avustralya kanada', 'avustralya frang', 'yeni zelanda yen', 'yeni zelanda frang', 'yeni zelanda usd',
        // 2. Emtialar
        'xauusd', 'xagusd', 'us crude oil', 'brent', 'natgas', 'copper', 'silver', 'gold', 'oil', 'ham petrol', 'brent petrol', 'doğalgaz', 'bakır', 'gümüş', 'ons altın',
        // Emtiaların halk arasında bilinen isimleri
        'altın', 'gümüş', 'ham petrol', 'brent petrol', 'doğal gaz', 'bakır', 'ons altın', 'petrol', 'doğalgaz', 'nat gaz', 'wti', 'xau', 'xag',
        // 3. Kripto Paralar
        'btc', 'eth', 'xrp', 'ltc', 'ada', 'doge', 'bnb', 'dot', 'sol', 'trx', 'bitcoin', 'ethereum', 'ripple', 'litecoin', 'cardano', 'dogecoin', 'binance coin', 'polkadot', 'solana', 'tron',
        // Kriptoların halk arasında bilinen isimleri
        'bitcoin', 'eth', 'ethereum', 'ripple', 'litecoin', 'cardano', 'dogecoin', 'doge', 'binance coin', 'bnb', 'polkadot', 'dot', 'solana', 'sol', 'tron', 'trx',
        // 4. Endeksler
        'sp500', 'dowjones', 'nasdaq', 'dax', 'ftse100', 'nikkei225', 'hang seng', 'sp 500', 'dow jones', 'nasdaq 100', 'dax30', 'ftse', 'nikkei', 'hang seng endeksi',
        // Endekslerin halk arasında bilinen isimleri
        'sp 500', 'dow jones', 'nasdaq', 'dax', 'ftse100', 'nikkei', 'hang seng', 's&p 500', 'dow', 'nasdaq 100', 'dax30', 'ftse', 'nikkei 225', 'hang seng endeksi',
        // Forex kurumu hakkında sorular ve destek ifadeleri
        'lisanslı mı', 'lisansı var mı', 'regüle mi', 'denetleniyor mu', 'güvenilir mi', 'güvenlik', 'şeffaflık',
        'komisyon oranı', 'spread oranı', 'swap oranı', 'hesap türleri', 'demo hesap', 'gerçek hesap',
        'hesap açma', 'hesap kapatma', 'hesap doğrulama', 'kimlik doğrulama',
    
        'canlı destek', 'müşteri temsilcisi', 'destek ekibi', 'yardım merkezi', 'destek hattı',
        'sorun bildir', 'şikayet', 'geri bildirim', 'destek talebi', 'ticket sistemi',
        'sorun yaşadım', 'yardım istiyorum', 'destek almak istiyorum',
    
        'web sitesi', 'platform', 'uygulama', 'mobil uygulama', 'giriş yapamıyorum', 'kayıt olamıyorum',
        'şifre sıfırlama', 'şifre unuttum', 'site çalışmıyor', 'site açılmıyor', 'platform hatası',
        'uygulama hatası', 'giriş sorunu', 'çıkış yapamıyorum',
    
        'eğitim içerikleri', 'webinar', 'analiz paylaşımı', 'sinyal paylaşımı', 'blog', 'makale',
        'videolar', 'e-kitap', 'rehber', 'öğrenmek istiyorum', 'bilgi almak istiyorum',
        'nasıl işlem yapılır', 'forex nedir', 'yatırım nasıl yapılır'
    ];
    
    foreach ($keywords as $kw) if (mb_strpos($t, $kw) !== false) return true;
    return false;
}

function is_malicious_or_illegal($text) {
    $t = text_norm($text);
    $bad = [
        // Mevcut kelimeler
        'dolandır', 'dolandırıc', 'scam', 'ponzi', 'saadet zinciri', 'hile', 'aldat',
        'para çal', 'çalmak', 'hesap boşalt', 'hack', 'hackle', 'crack', 'exploit', 'bug suistimal',
        'kimlik avı', 'phishing', 'carding', 'keylogger', 'trojan', 'malware', 'virüs', 'virus',
        'yasa dışı', 'illegal', 'kara para', 'para aklama', 'inside', 'içerden öğrenen',
        'pump and dump', 'manipülasyon', 'manipule', 'garantili kazanç', 'garanti kazanç', 'kesin kazanç', 'risksiz kazanç',
        'cüzdan çal', 'seed çal', 'wallet steal', 'seed phrase',
    
        // Forex özel olumsuzlar
        'forex tuzağı', 'forex dolandırıcılığı', 'forex mağdur', 'forex batırdı', 'forex yaktı',
        'kaldıraçla batma', 'yüksek kaldıraç riski', 'spread hilesi', 'stop avı', 'stop patlatma',
        'hesap sıfırlama', 'hesap patladı', 'margin call', 'zorunlu kapanış', 'hesap eridi',
        'demo kazancı', 'gerçekte kayıp', 'sinyal dolandırıcısı', 'sinyal tuzağı', 'sinyal grubu hilesi',
        'forex sinyal dolandırıcılığı', 'yatırım tavsiyesi değil', 'yatırım tavsiyesi gibi', 'garantili sinyal',
        'forex garantili kazanç', 'forex risksiz kazanç', 'forex kesin kazanç', 'forex manipülasyon',
        'forex içerden bilgi', 'forex insider', 'forex içeriden öğrenme', 'forex pump', 'forex dump',
        'forex yönlendirme', 'forex yönlü tuzak', 'forex aldatmaca', 'forex aldatıcı grafik',
        'forex grafik hilesi', 'forex teknik analiz tuzağı', 'forex temel analiz yalanı',
    
        // Ters köşe olabilecek ifadeler
        'profesyonel sinyal', 'gizli strateji', 'özel algoritma', 'kazandıran sistem', 'gizli kazanç yöntemi',
        'sadece üyeye özel', 'kapalı grup', 'sinyal odası', 'gizli telegram grubu', 'gizli whatsapp grubu',
        'gizli trade yöntemi', 'garantili trade', 'sıfır riskli yatırım', 'yatırım garantili', 'yatırımda kaybetmek yok',
        'her zaman kazandırır', 'zarar etme ihtimali yok', 'tek yönlü kazanç', 'sadece yukarı gider', 'asla düşmez',
        'forex kazandırır', 'forex her zaman kazandırır', 'forex risksizdir', 'forex garantidir'
    ];
    foreach ($bad as $kw) if (mb_strpos($t, $kw) !== false) return true;
    if (preg_match('/% ?100|% ?\d+\s*(garanti|kesin|risksiz)/u', $t)) return true;
    return false;
}

// === AJAX endpoint ===
if (isset($_GET['action']) && $_GET['action'] === 'chat') {
    header('Content-Type: application/json; charset=utf-8');
    $user_message = trim($_POST['message'] ?? '');
    if ($user_message === '') {
        echo json_encode(['ok' => false, 'reply' => 'You cannot send an empty message.']);
        exit;
    }
    if (is_malicious_or_illegal($user_message)) {
        echo json_encode([
            'ok' => true,
            'reply' => "No. I do not assist with fraud, theft, illegal or unethical requests. Please ask legitimate questions about Forex education, analysis, or risk management."
        ]);
        exit;
    }
    if (!is_forex_related($user_message)) {
        echo json_encode([
            'ok' => true,
            'reply' => "This bot only assists with **Forex** topics. You can ask about currency pairs, technical/fundamental analysis, risk management, pip/lot, leverage, brokers, MT5, and similar subjects."
        ]);
        exit;
    }
    global $BF_COPY;
    $system_prompt = "You are an assistant who only talks about Forex (FX) and always replies in English. Do not give investment advice; provide educational and general information only. Strictly refuse requests related to fraud, theft, illegal or unethical topics and remind users about safe and ethical practices. If appropriate, you may briefly highlight the company statement below in context:\n\n" .
        $BF_COPY . "\n\n" .
        "The company only uses the MetaTrader 5 (MT5) platform. Do not answer questions about MT4. Do not make exaggerated or unverified claims, and do not promise unrealistic results. Give short, clear, and actionable answers.";
    $payload = [
        "model" => $MODEL,
        "messages" => [
            ["role" => "system", "content" => $system_prompt],
            ["role" => "user", "content" => $user_message],
        ],
        "temperature" => 0.3,
        "max_tokens" => 450
    ];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $GROQ_API_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer " . $GROQ_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));
    $response = curl_exec($ch);
    $curl_err = curl_error($ch);
    curl_close($ch);
    if ($curl_err) {
        echo json_encode(['ok' => false, 'reply' => 'Sunucu hatası: ' . $curl_err]);
        exit;
    }
    $result = json_decode($response, true);
    $reply = $result['choices'][0]['message']['content'] ?? null;
    if (!$reply) {
        $err = $result['error']['message'] ?? 'Bilinmeyen hata';
        echo json_encode(['ok' => false, 'reply' => 'API yanıtı alınamadı: ' . $err]);
        exit;
    }
    echo json_encode(['ok' => true, 'reply' => $reply]);
    exit;
}
?>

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

    <!-- Custom Chatbot Styles -->
    <style>
        .chat-container {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            height: 400px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .chat {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            background: #f8f9fa;
            scrollbar-width: thin;
            scrollbar-color: #0d6efd #f8f9fa;
        }
        .message {
            display: flex;
            gap: 10px;
            margin: 12px 0;
            align-items: flex-start;
        }
        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #0d6efd;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex: 0 0 auto;
        }
        .message.user .avatar {
            background: #6c757d;
        }
        .bubble {
            padding: 12px 16px;
            border-radius: 8px;
            max-width: 80%;
            position: relative;
            background: #e9ecef;
            border: 1px solid #dee2e6;
        }
        .message.user .bubble {
            background: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
        }
        .tail {
            content: "";
            position: absolute;
            bottom: 0;
            width: 0;
            height: 0;
            border: 8px solid transparent;
        }
        .message.user .bubble .tail {
            right: -8px;
            border-left-color: #0d6efd;
            transform: translateY(20%);
        }
        .message.bot .bubble .tail {
            left: -8px;
            border-right-color: #dee2e6;
            transform: translateY(20%);
        }
        .system-note {
            font-size: 0.9rem;
            color: #6c757d;
            margin-left: 42px;
            margin-top: 4px;
        }
        .suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 10px;
            border-top: 1px solid #dee2e6;
            background: #fff;
        }
        .chip {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 20px;
            border: 1px solid #0d6efd;
            background: #f8f9fa;
            color: #0d6efd;
            cursor: pointer;
            transition: all 0.3s;
        }
        .chip:hover {
            background: #0d6efd;
            color: #fff;
        }
        .input-bar {
            display: flex;
            gap: 8px;
            padding: 12px;
            border-top: 1px solid #dee2e6;
            background: #fff;
        }
        .input-bar .form-control {
            border-radius: 8px;
            border-color: #ced4da;
        }
        .input-bar .btn-primary {
            border-radius: 8px;
            padding: 10px 20px;
        }
        .loading-dots::after {
            content: "";
            animation: dots 1.2s infinite steps(4, end);
        }
        @keyframes dots {
            0% { content: ""; }
            25% { content: "."; }
            50% { content: ".."; }
            75% { content: "..."; }
            100% { content: ""; }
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
                <a href="contact.php" class="nav-item nav-link active">Contact</a>
                <a href="signup.php" class="nav-item nav-link">Sign Up</a>
                <a class="btn btn-primary py-2 px-4 ms-3" type="submit" href="signup.php">Login</a>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Header Start -->
    <div class="container-fluid hero-header bg-light py-5 mb-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 mb-3 animated slideInDown">Contact Us</h1>
                    <nav aria-label="breadcrumb animated slideInDown">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Pages</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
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
                    <h1 class="display-6">Contact Us</h1>
                    <p class="text-primary fs-5 mb-0">If You Have Any Query, Please Contact Us</p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <!-- <a class="btn btn-primary py-3 px-4" href="">Say Hello</a> -->
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <p class="mb-2">Our office:</p>
                    <h4>123 Street, Rotterdam, Netherlands</h4>
                    <hr class="w-100">
                    <p class="mb-2">Call us:</p>
                    <h4>+012 345 6789</h4>
                    <hr class="w-100">
                    <p class="mb-2">Mail us:</p>
                    <h4>info@example.com</h4>
                    <hr class="w-100">
                    <p class="mb-2">Follow us:</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square btn-primary rounded-circle me-2" href=""><i
                                class="fab fa-twitter"></i></a>
                        <a class="btn btn-square btn-primary rounded-circle me-2" href=""><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-primary rounded-circle me-2" href=""><i
                                class="fab fa-youtube"></i></a>
                        <a class="btn btn-square btn-primary rounded-circle me-2" href=""><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-7 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <p class="mb-4">Ask our Forex Assistant about trading, analysis, or risk management.</p>
                    <div class="chat-container">
                        <div id="chat" class="chat" aria-live="polite">
                            <div class="message bot">
                                <div class="avatar">F</div>
                                <div class="bubble">
                                    Hello! I am your Forex assistant. I can help with topics like currency pairs, technical/fundamental analysis, pip/lot, leverage, and risk management.
                                    <div class="tail"></div>
                                </div>
                            </div>
                            <div class="system-note">Note: No answers for non-Forex or unethical requests.</div>
                        </div>
                        <div class="suggestions">
                            <span class="chip" data-q="Where should I place a stop-loss if RSI is above 70 on EURUSD 1H?">EURUSD • RSI & SL</span>
                            <span class="chip" data-q="How do I calculate position size with leverage and margin?">Position Size</span>
                            <span class="chip" data-q="How do I draw support/resistance for XAUUSD?">XAUUSD Support/Resistance</span>
                            <span class="chip" data-q="What are the pending order types in MT5?">MT5 Order Types</span>
                        </div>
                        <div class="input-bar">
                            <input id="user-input" class="form-control" type="text" placeholder="Type your Forex question... (e.g. How to calculate lot/pip value for GBPUSD?)">
                            <button id="send-btn" class="btn btn-primary">Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

    <!-- Google Map Start -->
    <div class="container-xxl py-5 px-0 wow fadeInUp" data-wow-delay="0.1s">
        <iframe class="w-100 mb-n2" style="height: 450px;"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2456.614552950156!2d4.469278515640985!3d51.92249837968539!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c4342a58e8e0d9%3A0x6b35e6f4b8a50c0d!2sRotterdam%2C%20Netherlands!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd"
            frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    </div>
    <!-- Google Map End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6">
                    <h1 class="text-primary mb-4"><img class="img-fluid me-2" src="img/icon-1.png" alt=""
                            style="width: 80px;">Birikim Finans</h1>
                    <span><b>Risk Warning:</b> Trading in the Forex market involves a high level of risk and may not be
                        suitable for all investors. Investors should assess their own risk tolerance and trade only with money they can afford to lose. The Forex market is highly volatile, and while there is potential for profit, significant losses can also occur. It is advised that investors conduct thorough research and seek professional advice if necessary.<br><a font-size="14px">We do not offer services in Turkey</a></span>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-4">Sign Up</h5>
                    <p>Enter your email address below:</p>
                    <div class="position-relative">
                        <form action="signup.php" method="post" class="d-flex">
                            <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text"
                                placeholder="Your email" id="email" name="email" required>
                            <button type="submit"
                                class="btn btn-primary py-2 px-3 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="mb-4">Get In Touch</h5>
                <p><i class="fa fa-map-marker-alt me-3"></i>123 Street, Rotterdam, Netherlands</p>
                <p><i class="fa fa-phone-alt me-3"></i>+31 6 8567 2247 - 0409 9381</p>
                    <p><i class="fa fa-envelope me-3"></i>info@example.com</p>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="mb-4">Our Services</h5>
                    <a class="btn btn-link">Currency Wallet</a>
                    <a class="btn btn-link">Currency Transaction</a>
                    <a class="btn btn-link">Bitcoin Investment</a>
                    <a class="btn btn-link">Token Sale</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="mb-4">Quick Links</h5>
                    <a class="btn btn-link" href="about.php">About Us</a>
                    <a class="btn btn-link" href="contact.php">Contact Us</a>
                    <a class="btn btn-link" href="service.php">Our Services</a>
                </div>
                <!--<div class="col-lg-3 col-md-6">
                <h5 class="mb-4">Follow Us</h5>
                    <div class="d-flex">
                        <a class="btn btn-square rounded-circle me-1" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-square rounded-circle me-1" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square rounded-circle me-1" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-square rounded-circle me-1" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>-->
            </div>
        </div>
        <div class="container-fluid copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a href="#">Birikim Finans</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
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

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <!-- Chatbot Javascript -->
    <script>
        (function () {
            const chat = document.getElementById('chat');
            const input = document.getElementById('user-input');
            const sendBtn = document.getElementById('send-btn');
            chat.scrollTop = chat.scrollHeight;

            document.querySelectorAll('.chip').forEach(chip => {
                chip.addEventListener('click', () => {
                    input.value = chip.getAttribute('data-q');
                    send();
                });
            });

            function addMessage(role, text, loading = false) {
                const wrap = document.createElement('div');
                wrap.className = 'message ' + (role === 'user' ? 'user' : 'bot');
                const avatar = document.createElement('div');
                avatar.className = 'avatar';
                avatar.textContent = role === 'user' ? 'U' : 'F';
                const bubble = document.createElement('div');
                bubble.className = 'bubble';
                bubble.innerHTML = escapeHtml(text) + '<div class="tail"></div>';
                wrap.appendChild(avatar);
                wrap.appendChild(bubble);
                chat.appendChild(wrap);
                chat.scrollTop = chat.scrollHeight;
                if (loading) bubble.classList.add('loading-dots');
                return bubble;
            }

            function escapeHtml(str) {
                return str.replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[s]);
            }

            async function send() {
                const msg = input.value.trim();
                if (!msg) return;
                sendBtn.disabled = true;
                addMessage('user', msg);
                const typingBubble = addMessage('bot', 'Typing', true);
                try {
                    const form = new FormData();
                    form.append('message', msg);
                    const res = await fetch('?action=chat', { method: 'POST', body: form });
                    const data = await res.json();
                    typingBubble.classList.remove('loading-dots');
                    typingBubble.innerHTML = escapeHtml(data.reply || 'An error occurred.') + '<div class="tail"></div>';
                } catch (e) {
                    typingBubble.classList.remove('loading-dots');
                    typingBubble.innerHTML = 'An error occurred. Please try again.<div class="tail"></div>';
                    console.error(e);
                } finally {
                    input.value = '';
                    input.focus();
                    sendBtn.disabled = false;
                    chat.scrollTop = chat.scrollHeight;
                }
            }

            sendBtn.addEventListener('click', send);
            input.addEventListener('keydown', (e) => { if (e.key === 'Enter') send(); });
        })();
    </script>
</body>

</html>