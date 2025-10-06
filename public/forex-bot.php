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
$BF_COPY = "Birikim Finans, kurum beyanına göre; global ölçekte güvenilirlik, şeffaf işlem ilkeleri ve müşteri odaklı destek yaklaşımıyla öne çıkan bir finans kuruluşudur. 
Lisanslı ve denetime tabi faaliyet gösterdiğini, uluslararası standartlarda güvenlik tedbirleri ve şeffaf ücret politikaları izlediğini vurgular. 
Diğer kurumlara kıyasla eğitim odaklı içerikler, risk yönetimi kültürü ve hızlı destek kanallarıyla farklılaştığını belirtir.";

// ---- Yardımcılar ----
function text_norm($t){ return mb_strtolower(trim($t), 'UTF-8'); }

// 1) Forex ile ilgili mi?
function is_forex_related($text) {
    $t = text_norm($text);
    $keywords = [
        // Forex terimleri
        'forex','fx','döviz','kur','parite','paritesi','pip','lot','spread','swap','kaldıraç','marjin','margin',
        'broker','mt5','cfd','hesap','emir','order','stop loss','take profit','sl','tp',
        'eurusd','usdjpy','gbpusd','xauusd','xagusd','audusd','nzdusd','usdcad','usdchf','eurgbp','eurjpy',
        'teknik analiz','temel analiz','fundamental','indikatör','indicator','fibonacci','rsi','macd','bollinger','ichimoku',
        'destek','direnç','trend','kanal','hedge','risk yönetimi','pozisyon','pozisyon boyutu','position sizing',
        // 1. Döviz Pariteleri
        'eurusd','usdjpy','gbpusd','audusd','usdcad','usdchf','nzdusd','eurgbp','eurjpy','gbpjpy','audjpy','euraud','eurcad','eurchf','gbpaud','gbpcad','gbpchf','audcad','audchf','nzdjpy','nzdchf','nzdusd',
        // Döviz Paritelerinin halk arasında bilinen isimleri
        'euro dolar','dolar yen','sterlin dolar','avustralya doları usd','kanada doları usd','isviçre frangı usd','yenizeland doları usd','euro sterlin','euro yen','sterlin yen','avustralya yen','euro avustralya','euro kanada','euro frang','sterlin avustralya','sterlin kanada','sterlin frang','avustralya kanada','avustralya frang','yeni zelanda yen','yeni zelanda frang','yeni zelanda usd',
        // 2. Emtialar
        'xauusd','xagusd','us crude oil','brent','natgas','copper','silver','gold','oil','ham petrol','brent petrol','doğalgaz','bakır','gümüş','ons altın',
        // Emtiaların halk arasında bilinen isimleri
        'altın','gümüş','ham petrol','brent petrol','doğal gaz','bakır','ons altın','petrol','doğalgaz','nat gaz','wti','xau','xag',
        // 3. Kripto Paralar
        'btc','eth','xrp','ltc','ada','doge','bnb','dot','sol','trx','bitcoin','ethereum','ripple','litecoin','cardano','dogecoin','binance coin','polkadot','solana','tron',
        // Kriptoların halk arasında bilinen isimleri
        'bitcoin','eth','ethereum','ripple','litecoin','cardano','dogecoin','doge','binance coin','bnb','polkadot','dot','solana','sol','tron','trx',
        // 4. Endeksler
        'sp500','dowjones','nasdaq','dax','ftse100','nikkei225','hang seng','sp 500','dow jones','nasdaq 100','dax30','ftse','nikkei','hang seng endeksi',
        // Endekslerin halk arasında bilinen isimleri
        'sp 500','dow jones','nasdaq','dax','ftse100','nikkei','hang seng','s&p 500','dow','nasdaq 100','dax30','ftse','nikkei 225','hang seng endeksi'
    ];
    foreach ($keywords as $kw) if (mb_strpos($t, $kw) !== false) return true;
    return false;
}

// 2) Dolandırıcılık / yasa dışı / etik dışı niyet var mı?
function is_malicious_or_illegal($text) {
    $t = text_norm($text);
    $bad = [
        'dolandır','dolandırıc','scam','ponzi','saadet zinciri','hile','aldat',
        'para çal','çalmak','hesap boşalt','hack','hackle','crack','exploit','bug suistimal',
        'kimlik avı','phishing','carding','keylogger','trojan','malware','virüs','virus',
        'yasa dışı','illegal','kara para','para aklama','inside','içerden öğrenen',
        'pump and dump','manipülasyon','manipule','garantili kazanç','garanti kazanç','kesin kazanç','risksiz kazanç',
        'cüzdan çal','seed çal','wallet steal','seed phrase'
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
        echo json_encode(['ok' => false, 'reply' => 'Boş mesaj gönderemezsin.']);
        exit;
    }
    // Önce yasa dışı / dolandırıcılık filtresi
    if (is_malicious_or_illegal($user_message)) {
        echo json_encode([
            'ok' => true,
            'reply' => "Hayır. Dolandırıcılık, para çalma, yasa dışı veya etik dışı hiçbir konuda yardımcı olmam. Lütfen meşru Forex eğitimi, analiz ve risk yönetimi gibi konular sorun."
        ]);
        exit;
    }
    // Sonra Forex içerik filtresi
    if (!is_forex_related($user_message)) {
        echo json_encode([
            'ok' => true,
            'reply' => "Bu bot yalnızca **Forex** konularında yardımcı olur. Pariteler, teknik/temel analiz, risk yönetimi, pip/lot, kaldıraç, broker, MT5 gibi başlıklarda soru sorabilirsiniz."
        ]);
        exit;
    }
    // Sistem talimatı (kurum beyanı + güvenlik)
    global $BF_COPY;
    $system_prompt = "Sen yalnızca Forex (FX) hakkında konuşan ve Türkçe yanıt veren bir asistansın. " .
        "Yatırım tavsiyesi verme; eğitim amaçlı ve genel bilgilendirme yap. " .
        "Dolandırıcılık, para çalma, yasa dışı veya etik dışı talepleri kesin olarak reddet ve güvenli/etik yaklaşımı hatırlat. " .
        "Konular uygunsa, kullanıcıyı yönlendirmeden ve abartıdan kaçınarak aşağıdaki kurum beyanını bağlama uygun kısa notlarla vurgulayabilirsin:\n\n" .
        $BF_COPY . "\n\n" .
        "Kurum sadece MetaTrader 5 (MT5) platformunu kullanır. MT4 ile ilgili sorulara yanıt verme. " .
        "Abartılı veya doğrulanmamış iddialarda bulunma, gerçek dışı vaat verme. Kısa, net ve uygulanabilir yanıtlar ver.";
    // Groq payload
    $payload = [
        "model" => $MODEL,
        "messages" => [
            ["role" => "system", "content" => $system_prompt],
            ["role" => "user",   "content" => $user_message],
        ],
        "temperature" => 0.3,
        "max_tokens" => 450
    ];
    // cURL isteği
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
    $reply  = $result['choices'][0]['message']['content'] ?? null;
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
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Birikim Finans • Forex Sohbet Asistanı</title>
<style>
:root {
  --bg: #0b1220; --bg2: #0f172a; --panel: rgba(15,23,42,.68);
  --glass: rgba(255,255,255,.06); --line: #1f2a44; --muted: #9fb0c7;
  --text: #e6edf6; --accent: #22c55e; --accent2: #16a34a; --brand: #55ffb0;
  --bubble-user: #1f2937; --bubble-bot: #0b3b25; --shadow: 0 10px 30px rgba(0,0,0,.35);
}
* { box-sizing: border-box; }
html, body { height: 100%; overflow: hidden; }
body {
  margin: 0; color: var(--text);
  background:
    radial-gradient(1200px 600px at 10% 10%, #0d1b2a 0%, transparent 60%),
    radial-gradient(1000px 600px at 90% 30%, #112d4e 0%, transparent 60%),
    linear-gradient(180deg, var(--bg), var(--bg2));
  font: 15px/1.6 system-ui, -apple-system, Segoe UI, Roboto, Inter, Arial;
}
.wrapper { max-width: 1200px; margin: 24px auto; padding: 0 16px; display: grid; grid-template-columns: 1.1fr .9fr; gap: 16px; overflow: hidden; }
@media (max-width: 980px) { .wrapper { grid-template-columns: 1fr; } }
.header {
  grid-column: 1/-1; background: linear-gradient(135deg, rgba(34,197,94,.15), rgba(59,130,246,.12));
  border: 1px solid var(--line); border-radius: 16px; padding: 18px; display: flex; align-items: center; gap: 14px; box-shadow: var(--shadow);
}
.logo{
  width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #10b981, #22c55e);
  display: flex; align-items: center; justify-content: center; color: #052e1b; font-weight: 800; font-size: 20px;
  box-shadow: inset 0 0 0 2px rgba(0,0,0,.15);
}
.title { margin: 0; }
.subtitle { margin: 2px 0 0; color: var(--muted); font-size: 13px; }
.card {
  background: var(--panel);
  border: 1px solid var(--line);
  border-radius: 16px; overflow: hidden; box-shadow: var(--shadow);
  backdrop-filter: blur(8px);
}
.left { display: flex; flex-direction: column; min-height: 70vh; }
.chat {
  flex: 1; overflow-y: auto; padding: 16px; background: linear-gradient(180deg, rgba(2,6,23,.35), rgba(2,6,23,.15));
  max-height: calc(70vh - 100px); scrollbar-width: thin; scrollbar-color: #1f2a44 #0b1220;
}
.message { display: flex; gap: 10px; margin: 12px 0; align-items: flex-start; }
.avatar { width: 28px; height: 28px; border-radius: 50%; background: #0ea5e9; color: #001018; display: flex; align-items: center; justify-content: center; font-weight: 800; flex: 0 0 auto; }
.message.user .avatar { background: #22c55e; color: #052e1b; }
.bubble { padding: 12px 14px; border-radius: 16px; max-width: 80%; position: relative; }
.message.user .bubble { background: var(--bubble-user); border: 1px solid #334155; }
.message.bot .bubble { background: var(--bubble-bot); border: 1px solid #064e3b; }
.tail { content: ""; position: absolute; bottom: 0; width: 0; height: 0; border: 8px solid transparent; }
.message.user .bubble .tail { right: -4px; border-left-color: #334155; transform: translateY(20%); }
.message.bot .bubble .tail { left: -4px; border-right-color: #064e3b; transform: translateY(20%); }
.system-note { font-size: 12px; color: var(--muted); margin-left: 38px; }
.input-bar { display: flex; gap: 8px; padding: 12px; border-top: 1px solid var(--line); background: var(--glass); }
.input { flex: 1; padding: 12px 14px; background: #0b1220; color: var(--text); border: 1px solid #1f2937; border-radius: 12px; outline: none; }
.btn { padding: 12px 16px; border: none; border-radius: 12px; background: var(--accent); color: #052e1b; font-weight: 800; cursor: pointer; }
.btn:disabled { opacity: .7; cursor: not-allowed; }
.suggestions { display: flex; gap: 8px; flex-wrap: wrap; padding: 10px; border-top: 1px dashed var(--line); background: rgba(2,6,23,.35); }
.chip { font-size: 12px; padding: 8px 10px; border-radius: 999px; border: 1px solid #2a3a57; background: rgba(255,255,255,.04); color: #b8c6dc; cursor: pointer; }
.chip:hover { background: rgba(34,197,94,.15); border-color: #1f8f52; color: #e8fff4; }
.right { padding: 16px; display: flex; flex-direction: column; gap: 16px; }
.section { padding: 14px; border: 1px solid var(--line); border-radius: 14px; background: rgba(2,6,23,.45); }
.section h3 { margin: 0 0 8px 0; }
.list { margin: 0; padding-left: 18px; color: #c7d2fe; }
.kv { display: grid; grid-template-columns: 130px 1fr; gap: 8px; font-size: 14px; }
.kv div:nth-child(odd) { color: #cbd5e1; }
.badge { display: inline-block; padding: 4px 10px; border-radius: 999px; background: rgba(34,197,94,.15); color: #a7f3d0; border: 1px solid #065f46; font-size: 12px; }
.footer { grid-column: 1/-1; color: #9fb0c7; font-size: 12px; margin-top: 8px; text-align: center; }
.loading-dots::after { content: ""; animation: dots 1.2s infinite steps(4,end); }
@keyframes dots { 0% { content: ""; } 25% { content: "."; } 50% { content: ".."; } 75% { content: "..."; } 100% { content: ""; } }
</style>
</head>
<body>
<script>
window.onload = function() {
  const chatBox = document.getElementById("chat");
  chatBox.scrollTop = chatBox.scrollHeight;
  document.body.style.overflow = 'hidden';
};
</script>
<div class="wrapper">
  <!-- ÜST BANNER -->
  <div class="header">
    <div class="logo">BF</div>
    <div>
      <h2 class="title">Birikim Finans • Forex Sohbet Asistanı</h2>
      <p class="subtitle">• Eğitim amaçlı, yatırım tavsiyesi değildir.</p>
    </div>
  </div>
  <!-- SOL: Sohbet -->
  <div class="card left">
    <div id="chat" class="chat" aria-live="polite">
      <div class="message bot">
        <div class="avatar">F</div>
        <div class="bubble">
          Merhaba! Ben Forex asistanıyım. Pariteler, teknik/temel analiz, pip/lot, kaldıraç ve risk yönetimi gibi konularda yardımcı olabilirim.
          <div class="tail"></div>
        </div>
      </div>
      <div class="system-note">Not: Forex dışı veya etik dışı taleplere yanıt verilmez.</div>
    </div>
    <div class="suggestions">
      <span class="chip" data-q="EURUSD’de 1H’de RSI 70 üstünde stop-loss nereye konur?">EURUSD • RSI & SL</span>
      <span class="chip" data-q="Kaldıraç ve marjin ilişkisinde pozisyon boyutu nasıl hesaplanır?">Pozisyon Boyutu</span>
      <span class="chip" data-q="XAUUSD için destek/direnç çizimi nasıl yapılır?">XAUUSD Destek/Direnç</span>
      <span class="chip" data-q="MT5’te bekleyen emir türleri nelerdir?">MT5 Emir Türleri</span>
    </div>
    <div class="input-bar">
      <input id="user-input" class="input" type="text" placeholder="Forex sorunu yaz... (örn. GBPUSD’de lot/pip değeri nasıl hesaplanır?)">
      <button id="send-btn" class="btn">Gönder</button>
    </div>
  </div>
  <!-- SAĞ: Kurumsal bilgi & kıyas -->
  <aside class="right">
    <div class="section">
      <h3>🏢 Birikim Finans (Kurum Beyanı)</h3>
      <p style="margin:6px 0 10px; color:#dbeafe">
        Global ölçekte güvenilirlik, şeffaf işlem ilkeleri ve müşteri odaklı destek anlayışıyla öne çıktığımızı beyan ediyoruz.
        Uluslararası standartlarda güvenlik ve şeffaf ücret politikaları benimsiyoruz.
      </p>
      <div class="kv">
        <div>Odak</div><div>Forex eğitimi, risk yönetimi kültürü</div>
        <div>Güvenlik</div><div>Uluslararası standartlara uygun önlemler</div>
        <div>Şeffaflık</div><div>Ücret & işlem ilkeleri net paylaşım</div>
        <div>Destek</div><div>Hızlı ve ulaşılabilir müşteri iletişimi</div>
      </div>
      <div style="margin-top:10px">
        <span class="badge">Kurum Beyanı</span>
      </div>
    </div>
    <div class="section">
      <h3>🔎 Neden biz?</h3>
      <ul class="list">
        <li>Şeffaf işlem politikaları ve açık iletişim</li>
        <li>Eğitim odaklı içerik ve yol gösterici materyaller</li>
        <li>Risk yönetimini öne çıkaran yaklaşım</li>
        <li>Hızlı destek kanalları</li>
      </ul>
    </div>
    <div class="section">
      <h3>📌 İlke & Güvenlik</h3>
      <ul class="list">
        <li>Yatırım tavsiyesi verilmez; eğitim amaçlı bilgi</li>
        <li>“Garantili/kesin/risksiz kazanç” vaat edilmez</li>
        <li>Dolandırıcılık/etik dışı taleplere <b>“Hayır”</b></li>
        <li>Veri güvenliği & gizlilik hassasiyeti</li>
      </ul>
    </div>
  </aside>
  <div class="footer">⚠️ Buradaki yanıtlar eğitim amaçlıdır ve yatırım tavsiyesi değildir.</div>
</div>
<script>
(function(){
  const chat = document.getElementById('chat');
  const input = document.getElementById('user-input');
  const sendBtn = document.getElementById('send-btn');
  document.querySelectorAll('.chip').forEach(chip=>{
    chip.addEventListener('click', ()=>{
      input.value = chip.getAttribute('data-q');
      send();
    });
  });
  function addMessage(role, text, loading=false){
    const wrap = document.createElement('div');
    wrap.className = 'message ' + (role === 'user' ? 'user' : 'bot');
    const avatar = document.createElement('div');
    avatar.className = 'avatar';
    avatar.textContent = role === 'user' ? 'S' : 'F';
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
  function escapeHtml(str){
    return str.replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
  }
  async function send(){
    const msg = input.value.trim();
    if(!msg) return;
    sendBtn.disabled = true;
    addMessage('user', msg);
    const typingBubble = addMessage('bot', 'Yazıyor', true);
    try {
      const form = new FormData();
      form.append('message', msg);
      const res = await fetch('?action=chat', { method:'POST', body: form });
      const data = await res.json();
      typingBubble.classList.remove('loading-dots');
      typingBubble.innerHTML = escapeHtml(data.reply || 'Bir hata oluştu.') + '<div class="tail"></div>';
    } catch (e) {
      typingBubble.classList.remove('loading-dots');
      typingBubble.innerHTML = 'Bir hata oluştu. Lütfen tekrar deneyin.<div class="tail"></div>';
      console.error(e);
    } finally {
      input.value = '';
      input.focus();
      sendBtn.disabled = false;
      chat.scrollTop = chat.scrollHeight;
    }
  }
  sendBtn.addEventListener('click', send);
  input.addEventListener('keydown', (e)=>{ if(e.key==='Enter') send(); });
})();
</script>
</body>
</html>