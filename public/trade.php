<?php
$symbol   = $_GET['s'] ?? 'EURUSD';
$interval = $_GET['i'] ?? '1';
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8" />
  <title>Terminal • <?=htmlspecialchars($symbol)?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    html,body{height:100%;margin:0}
    #tv_wrap{height:100vh;width:100vw}
  </style>
</head>
<body>
  <div id="tv_wrap"></div>

  <script src="/charting_library/charting_library/charting_library.js"></script>
<script src="/charting_library/datafeeds/udf/dist/bundle.js"></script>
<div id="tv" style="height:70vh"></div>
<div style="padding:.75rem 0">
  Qty: <input id="qty" type="number" value="10000" min="1" step="1">
  <button id="btnLong">Long</button>
  <button id="btnShort">Short</button>
</div>

<table id="positions" border="1" cellspacing="0" cellpadding="6">
  <thead><tr><th>Symbol</th><th>Side</th><th>Qty</th><th>Avg</th><th>Price</th><th>PnL</th></tr></thead>
  <tbody></tbody>
</table>

<script>
const symbol   = "EURUSD";
const datafeed = new Datafeeds.UDFCompatibleDatafeed("/api/datafeed", 10_000);

const widget = new TradingView.widget({
  container: "tv",
  library_path: "/charting_library/charting_library/",
  datafeed, symbol, interval: "1", autosize: true, locale: "en", timezone: "Etc/UTC",
  // tüm toolbarlar açık olsun:
  disabled_features: [],
  enabled_features: [
    "header_symbol_search","header_fullscreen_button","header_compare",
    "study_templates","left_toolbar","header_saveload","use_localstorage_for_settings"
  ],
  favorites: { intervals: ["1","3","5","15","30","45","60","120","240","1D","1W","1M"] },
});
</script>
</body>
</html>
