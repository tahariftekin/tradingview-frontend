// ./custom-datafeed.js
// UDFCompatibleDatafeed'i genişletip subscribeBars'ı SSE (EventSource) ile gerçek-zamanlı yapıyoruz.
(function () {
  class MyDatafeed extends Datafeeds.UDFCompatibleDatafeed {
    constructor(url, updateInterval) {
      super(url, updateInterval);
      this._streams = {};
    }

    // Gerçek zamanlı bar akışı
    subscribeBars(symbolInfo, resolution, onRealtimeCallback, subscriberUID, onResetCacheNeededCallback) {
      // Önce standart polling kalsın (super çağrısı)
      super.subscribeBars(symbolInfo, resolution, onRealtimeCallback, subscriberUID, onResetCacheNeededCallback);

      // Ardından SSE kanalı açalım (opsiyonel ama canlılık için güzel)
      const url = `/api/datafeed/stream.php?symbol=${encodeURIComponent(symbolInfo.name)}&resolution=${encodeURIComponent(resolution)}`;
      const es = new EventSource(url);

      es.onmessage = (ev) => {
        try {
          const b = JSON.parse(ev.data);
          // TradingView bar objesi: time ms cinsinden ister
          onRealtimeCallback({
            time: (b.t || b.time) * 1000,  // saniyeyi ms'e çevir
            open: b.o, high: b.h, low: b.l, close: b.c, volume: b.v ?? 0
          });
        } catch (e) {
          console.error('SSE parse error', e);
        }
      };

      es.onerror = () => {
        // bağlantı koptuysa otomatik yeniden bağlanır; kesersek kapat
        // console.warn('SSE error; closing');
        // es.close();
      };

      this._streams[subscriberUID] = es;
    }

    unsubscribeBars(subscriberUID) {
      try {
        if (this._streams[subscriberUID]) {
          this._streams[subscriberUID].close();
          delete this._streams[subscriberUID];
        }
      } catch (_) {}
      // polling’i de düzgün kapat
      super.unsubscribeBars(subscriberUID);
    }
  }

  // global'e at
  window.MyDatafeed = MyDatafeed;
})();
