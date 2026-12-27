<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Pwa extends BaseController
{
    public function manifest(): ResponseInterface
    {
        $manifest = [
            'name' => 'Smart Cashier - Kasir Bu Ifa',
            'short_name' => 'Kasir Bu Ifa',
            'description' => 'Aplikasi kasir POS, buku kasbon, dan rekap omzet toko.',
            'start_url' => base_url('kasir'),
            'scope' => base_url(),
            'display' => 'standalone',
            'orientation' => 'portrait-primary',
            'background_color' => '#0f172a',
            'theme_color' => '#0284c7',
            'lang' => 'id',
            'icons' => [
                [
                    'src' => base_url('public/images/pwa/icon-192.png'),
                    'sizes' => '192x192',
                    'type' => 'image/png',
                    'purpose' => 'any',
                ],
                [
                    'src' => base_url('public/images/pwa/icon-512.png'),
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any',
                ],
                [
                    'src' => base_url('public/images/pwa/icon-maskable-512.png'),
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'maskable',
                ],
            ],
        ];

        return $this->response
            ->setHeader('Content-Type', 'application/manifest+json; charset=utf-8')
            ->setBody((string) json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    }

    public function serviceWorker(): ResponseInterface
    {
        $offlineUrl = base_url('offline');
        $precacheAssets = [
            $offlineUrl,
            base_url('public/css/template.css'),
            base_url('public/css/bootstrap-icons.min.css'),
            base_url('public/css/sweetalert2.min.css'),
            base_url('public/js/jquery.min.js'),
            base_url('public/js/sweetalert2.all.min.js'),
            base_url('public/js/app-ui.js'),
            base_url('public/images/pwa/icon-192.png'),
            base_url('public/images/pwa/icon-512.png'),
        ];

        $assetsJson = json_encode($precacheAssets, JSON_UNESCAPED_SLASHES);
        $offlineJson = json_encode($offlineUrl, JSON_UNESCAPED_SLASHES);

        $script = <<<JS
const CACHE_NAME = 'kasir-bu-ifa-shell-v4';
const OFFLINE_URL = {$offlineJson};
const PRECACHE_ASSETS = {$assetsJson};

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(PRECACHE_ASSETS))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    if (url.origin !== self.location.origin) return;

    // Never cache authenticated HTML pages so CSRF tokens and session state stay fresh.
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).catch(() => caches.match(OFFLINE_URL))
        );
        return;
    }

    const isStaticAsset = /\/public\/(css|js|images|fonts)\//.test(url.pathname);
    if (!isStaticAsset) return;

    event.respondWith(
        caches.match(req).then((cached) => {
            const networkFetch = fetch(req).then((res) => {
                if (res && res.status === 200 && res.type === 'basic') {
                    const copy = res.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
                }
                return res;
            });
            return cached || networkFetch;
        })
    );
});
JS;

        return $this->response
            ->setHeader('Content-Type', 'application/javascript; charset=utf-8')
            ->setHeader('Service-Worker-Allowed', '/')
            ->setHeader('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->setBody($script);
    }

    public function offline(): string
    {
        return view('pwa/offline');
    }
}
