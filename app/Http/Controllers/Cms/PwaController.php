<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Services\PwaService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class PwaController extends Controller
{
    public function manifest(PwaService $pwa): JsonResponse
    {
        return response()->json($pwa->manifest(), 200, [
            'Content-Type' => 'application/manifest+json; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function serviceWorker(PwaService $pwa): HttpResponse
    {
        return response($pwa->serviceWorkerScript(), 200, [
            'Content-Type' => 'application/javascript; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function offline(): Response
    {
        return Inertia::render('public/offline');
    }
}
