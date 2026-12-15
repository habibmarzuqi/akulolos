<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\PencarianAction;
use App\Domain\Cms\Actions\SeoAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PencarianController extends Controller
{
    public function index(Request $request, PencarianAction $pencarian, SeoAction $seo): Response
    {
        $query = (string) $request->query('q', '');
        $type = (string) $request->query('type', 'all');

        return Inertia::render('public/search', [
            ...$pencarian->search($query, $type),
            'seo' => $seo->resolveForRoute('search', '/search', 'Pencarian Konten AKULOLOS'),
        ]);
    }

    public function reindex(Request $request, PencarianAction $pencarian): RedirectResponse
    {
        Gate::authorize('m02.pencarian');

        /** @var User $actor */
        $actor = $request->user();
        $entries = $pencarian->rebuildIndex($actor);

        return back()->with('status', 'Indeks pencarian publik diperbarui ('.count($entries).' entri terbit).');
    }
}
