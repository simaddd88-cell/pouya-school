/* سرویس‌ورکر پویای علم: فقط فایل‌های ثابت کش می‌شوند؛ هیچ پاسخ API یا صفحهٔ ورودشده‌ای ذخیره نمی‌شود. */
const VER = 'pouya-v3';
const STATIC = 'static-' + VER;
const OFFLINE = 'offline.html';

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(STATIC).then((c) => c.addAll([OFFLINE, 'assets/images/pwa-192.png'])).then(() => self.skipWaiting()));
});
self.addEventListener('activate', (e) => {
  e.waitUntil(caches.keys().then((ks) => Promise.all(ks.filter((k) => k !== STATIC).map((k) => caches.delete(k)))).then(() => self.clients.claim()));
});
self.addEventListener('fetch', (e) => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== location.origin) return;
  const path = url.pathname;
  if (/\/(api|panel|admin|teacher|parent|storage|uploads)\//.test(path)) return; // هرگز کش نشود
  if (req.mode === 'navigate') {
    e.respondWith(fetch(req).catch(() => caches.match(OFFLINE)));
    return;
  }
  if (/\/assets\//.test(path)) {
    e.respondWith(caches.open(STATIC).then((c) => c.match(req).then((hit) => {
      const net = fetch(req).then((r) => { if (r.ok) c.put(req, r.clone()); return r; }).catch(() => hit);
      return hit || net;
    })));
  }
});
