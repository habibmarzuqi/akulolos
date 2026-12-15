<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\KatalogAction;
use App\Domain\Cms\Actions\SeoAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\PublishCatalogRequest;
use App\Http\Requests\Cms\SaveCatalogDraftRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class KatalogController extends Controller
{
    public function index(Request $request, KatalogAction $katalog, SeoAction $seo): Response
    {
        $search = (string) $request->query('q', '');
        $program = (string) $request->query('program', '');
        $data = $katalog->publicCatalog($search, $program);

        return Inertia::render('public/programs', [
            ...$data,
            'seo' => $seo->resolveForRoute('programs', '/programs', $data['intro']['title'] ?? 'Katalog Program AKULOLOS'),
        ]);
    }

    public function saveDraft(SaveCatalogDraftRequest $request, KatalogAction $katalog): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        try {
            $katalog->saveDraft(
                $actor,
                (string) $request->validated('title'),
                (string) $request->validated('body'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Draft pengantar katalog disimpan.');
    }

    public function publish(PublishCatalogRequest $request, KatalogAction $katalog): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $rawPublishedAt = $request->validated('published_at');
        $publishedAt = is_string($rawPublishedAt) && $rawPublishedAt !== ''
            ? CarbonImmutable::parse($rawPublishedAt, 'UTC')
            : null;

        try {
            $katalog->publish($actor, $publishedAt);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Pengantar katalog berhasil diterbitkan.');
    }
}
