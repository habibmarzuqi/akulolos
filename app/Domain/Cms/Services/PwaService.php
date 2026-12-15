<?php

namespace App\Domain\Cms\Services;

class PwaService
{
    public const CACHE_NAME = 'akulolos-shell-v1';

    /**
     * @var list<string>
     */
    public const EXCLUDED_PREFIXES = ['/api/', '/app/', '/admin/', '/settings/', '/login', '/register', '/logout'];

    /**
     * @return array<string, mixed>
     */
    public function manifest(): array
    {
        return [
            'name' => (string) config('app.name', 'AKULOLOS'),
            'short_name' => 'AKULOLOS',
            'description' => 'Platform Persiapan Seleksi Nasional & Tryout CAT',
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => '#0f172a',
            'icons' => [
                [
                    'src' => '/logo.svg',
                    'sizes' => 'any',
                    'type' => 'image/svg+xml',
                    'purpose' => 'any',
                ],
                [
                    'src' => '/favicon.ico',
                    'sizes' => '48x48',
                    'type' => 'image/x-icon',
                ],
            ],
        ];
    }

    public function serviceWorkerScript(): string
    {
        $cacheName = self::CACHE_NAME;
        $excludedJson = json_encode(self::EXCLUDED_PREFIXES, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        return <<<JS
const CACHE_NAME = '{$cacheName}';
const OFFLINE_URL = '/offline';
const EXCLUDED_PREFIXES = {$excludedJson};

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll([OFFLINE_URL, '/favicon.ico']))
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') {
    return;
  }

  const url = new URL(event.request.url);
  if (url.origin !== self.location.origin) {
    return;
  }

  if (EXCLUDED_PREFIXES.some((prefix) => url.pathname.startsWith(prefix))) {
    return;
  }

  if (event.request.mode === 'navigate') {
    event.respondWith(
      fetch(event.request).catch(() => caches.match(OFFLINE_URL))
    );
  }
});
JS;
    }
}
