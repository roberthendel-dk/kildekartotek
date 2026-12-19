/* Kildekartotek service worker – cacher KUN selve appen (statiske filer fra samme adresse).
   Kildedata ligger i Excel-filen og hentes via filsystemet eller Dropbox' API; de passerer aldrig gennem denne cache. */
const CACHE = 'kildekartotek-7ae1aa159aeb';
const APP = ['./', './index.html', './manifest.webmanifest', './ikoner/ikon-192.png', './ikoner/ikon-512.png', './ikoner/ikon-maskable-512.png', './ikoner/apple-touch-icon.png'];
self.addEventListener('install', (e) => { e.waitUntil(caches.open(CACHE).then((c) => c.addAll(APP)).then(() => self.skipWaiting())); });
self.addEventListener('activate', (e) => { e.waitUntil(caches.keys().then((n) => Promise.all(n.filter((x) => x.startsWith('kildekartotek-') && x !== CACHE).map((x) => caches.delete(x)))).then(() => self.clients.claim())); });
self.addEventListener('fetch', (e) => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return; // fx Dropbox: aldrig røres
  const sti = './' + url.pathname.slice(new URL(self.registration.scope).pathname.length);
  const erSide = req.mode === 'navigate' && (sti === './' || sti === './index.html');
  if (erSide) {
    // Netværk først, så nye versioner altid hentes; cache kun som reserve offline.
    e.respondWith(fetch(req).then((r) => { if (r.ok) { const k = r.clone(); caches.open(CACHE).then((c) => c.put('./index.html', k)); } return r; }).catch(() => caches.match('./index.html')));
    return;
  }
  if (APP.includes(sti)) e.respondWith(caches.match(req).then((r) => r || fetch(req)));
});
