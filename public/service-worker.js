const CACHE_NAME = 'capstone-cache-v4';
const PRECACHE_URLS = [
  '/manifest.json',
  '/offline.html',
  '/login',
  // User app shell routes (best-effort; will be cached if they exist)
  '/user_dashboard',
  '/user_dashboard/newsurvey',
  '/user_dashboard/mysurvey',
  '/user_dashboard/pending_survey',
  '/user_dashboard/user_report',
  '/images/logo1.png',
  '/css/login.css',
  '/css/user_dashboard/user_design.css',
  '/css/user_dashboard/user_sidebar.css',
  '/css/admin_dashboard/admin_design.css',
  '/js/sidebar.js',
  '/asset/adminjs/add_user.js',
  '/asset/adminjs/analytics.js',
  '/asset/adminjs/animal.js',
  '/asset/adminjs/category.js',
  '/asset/adminjs/services.js',
  '/asset/adminjs/supplier.js',
  '/asset/adminjs/supply.js',
  '/asset/adminjs/totalanimals.js',
  '/asset/userjs/mysurvey.js',
  '/asset/userjs/newsurvey.js',
  '/asset/userjs/offline-storage.js'
];

// External CDN assets needed for the login shell (precache for first-run offline)
const PRECACHE_CDN_URLS = [
  // Older versions used on some pages
  'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css',
  'https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js',
  'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js',
  // Newer versions used on other pages (newsurvey)
  'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
  'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
  'https://code.jquery.com/jquery-3.6.0.min.js',
  'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css',
  'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return Promise.all(
        [
          ...PRECACHE_URLS.map(url => cache.add(url).catch(() => undefined)),
          ...PRECACHE_CDN_URLS.map(url => cache.add(url).catch(() => undefined))
        ]
      );
    })
  );
  self.skipWaiting();
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.filter(name => name !== CACHE_NAME).map(name => caches.delete(name))
      );
    })
  );
  self.clients.claim();
});

// Helper: Cache-first for static assets
function cacheFirst(event) {
  event.respondWith(
    caches.match(event.request).then(cached => {
      return (
        cached || fetch(event.request).then(response => {
          const copy = response.clone();
          caches.open(CACHE_NAME).then(cache => cache.put(event.request, copy));
          return response;
        })
      );
    })
  );
}

// Helper: Network-first for navigations and JSON, fallback to cache/offline
function networkFirst(event) {
  event.respondWith(
    fetch(event.request)
      .then(response => {
        const copy = response.clone();
        caches.open(CACHE_NAME).then(cache => cache.put(event.request, copy));
        // For navigations, also cache as last-good shell
        if (event.request.mode === 'navigate') {
          const shellRequest = new Request('/__app_shell__');
          caches.open(CACHE_NAME).then(cache => cache.put(shellRequest, response.clone()));
          try {
            const url = new URL(response.url || event.request.url);
            if (url.pathname.startsWith('/user_dashboard')) {
              const userShellReq = new Request('/__app_shell_user__');
              caches.open(CACHE_NAME).then(cache => cache.put(userShellReq, response.clone()));
            }
          } catch (_) {}
        }
        return response;
      })
      .catch(async () => {
        const cache = await caches.open(CACHE_NAME);
        const cached = await cache.match(event.request);
        if (cached) return cached;
        // Try cached login shell if available
        const userShell = await cache.match('/__app_shell_user__');
        if (userShell && event.request.mode === 'navigate') return userShell;
        const lastGood = await cache.match('/__app_shell__');
        if (lastGood && event.request.mode === 'navigate') return lastGood;
        const cachedLogin = await cache.match('/login');
        if (cachedLogin && event.request.mode === 'navigate') return cachedLogin;
        // Fallback to offline page for navigations
        if (event.request.mode === 'navigate') {
          return cache.match('/offline.html');
        }
        return new Response('Offline', { status: 503, statusText: 'Offline' });
      })
  );
}

self.addEventListener('fetch', event => {
  // Only handle GET requests
  if (event.request.method !== 'GET') return;

  const url = new URL(event.request.url);

  // Navigation requests: try network, fall back to cache/offline
  if (event.request.mode === 'navigate') {
    networkFirst(event);
    return;
  }

  // Static assets: cache-first
  if (
    url.pathname.endsWith('.css') ||
    url.pathname.endsWith('.js') ||
    url.pathname.endsWith('.png') ||
    url.pathname.endsWith('.jpg') ||
    url.pathname.endsWith('.jpeg') ||
    url.pathname.endsWith('.gif') ||
    url.pathname.endsWith('.svg') ||
    url.pathname.endsWith('.ico') ||
    url.pathname.endsWith('manifest.json')
  ) {
    cacheFirst(event);
    return;
  }

  // JSON/API GETs: network-first with cache fallback
  if (event.request.headers.get('accept')?.includes('application/json')) {
    networkFirst(event);
    return;
  }
});