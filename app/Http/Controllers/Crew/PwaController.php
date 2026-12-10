<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\CrewAppSetting;
use Illuminate\Http\Response;

class PwaController extends Controller
{
    public function manifest(): Response
    {
        $iconPath = CrewAppSetting::getValue('company_icon') ?: CrewAppSetting::getValue('company_logo_light');
        $iconSrc = $iconPath ? asset('storage/' . $iconPath) : url('/crew-site/icon.svg');
        $iconType = $iconPath && str_ends_with(strtolower($iconPath), '.png') ? 'image/png' : 'image/svg+xml';

        $manifest = [
            'name' => 'FIXS Crew-Site — PT Frosta Inti Kreasi',
            'short_name' => 'FIXS Crew',
            'description' => 'Site Attendance & HR Portal PT Frosta Inti Kreasi',
            'start_url' => '/crew-site/',
            'scope' => '/crew-site/',
            'display' => 'standalone',
            'orientation' => 'portrait-primary',
            'background_color' => '#09090B',
            'theme_color' => '#18181B',
            'icons' => [
                [
                    'src' => $iconSrc,
                    'sizes' => '192x192',
                    'type' => $iconType,
                    'purpose' => 'any maskable',
                ],
                [
                    'src' => $iconSrc,
                    'sizes' => '512x512',
                    'type' => $iconType,
                    'purpose' => 'any maskable',
                ],
            ],
        ];

        return response(json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), 200, [
            'Content-Type' => 'application/manifest+json',
            'Cache-Control' => 'no-cache',
        ]);
    }

    public function icon(): Response
    {
        $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
  <rect width="512" height="512" rx="96" fill="#18181B"/>
  <rect x="28" y="28" width="456" height="456" rx="72" fill="none" stroke="#3F3F46" stroke-width="8"/>
  <text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#FAFAFA" font-family="system-ui, -apple-system, sans-serif" font-size="184" font-weight="700" letter-spacing="-4">FIK</text>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function serviceWorker(): Response
    {
        $js = <<<'JS'
const CACHE_NAME = 'fixs-crew-site-v7';
const CORE_URLS = [
  '/crew-site/',
  '/crew-site/login',
  '/crew-site/manifest.webmanifest',
  '/crew-site/icon.svg',
  '/js/crew-app.js'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(CORE_URLS).catch(() => {}))
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k.startsWith('fixs-crew-site-') && k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  const url = new URL(req.url);

  // Strictly scope caching to /crew-site/* and /js/crew-app.js and /build/*
  const allowed =
    url.origin === self.location.origin &&
    (url.pathname.startsWith('/crew-site') || url.pathname === '/js/crew-app.js' || url.pathname.startsWith('/build/'));

  if (!allowed || req.method !== 'GET') {
    return;
  }

  // Never cache API sync responses
  if (url.pathname.startsWith('/crew-site/api/')) {
    return;
  }

  // Network-first for HTML pages, cache-first for static assets
  if (req.headers.get('accept') && req.headers.get('accept').includes('text/html')) {
    event.respondWith(
      fetch(req)
        .then((res) => {
          if (res.ok) {
            const copy = res.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
          }
          return res;
        })
        .catch(() => caches.match(req).then((cached) => cached || caches.match('/crew-site/')))
    );
    return;
  }

  event.respondWith(
    caches.match(req).then((cached) => {
      if (cached) return cached;
      return fetch(req).then((res) => {
        if (res.ok) {
          const copy = res.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
        }
        return res;
      });
    })
  );
});
JS;

        return response($js, 200, [
            'Content-Type' => 'application/javascript',
            'Service-Worker-Allowed' => '/crew-site/',
            'Cache-Control' => 'no-cache',
        ]);
    }
}
