<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\ArtikelAction;
use App\Domain\Cms\Actions\SeoAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\PublishArticleRequest;
use App\Http\Requests\Cms\StoreArticleRequest;
use App\Http\Requests\Cms\UpdateArticleRequest;
use App\Models\Article;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class ArtikelController extends Controller
{
    public function index(Request $request, ArtikelAction $artikel, SeoAction $seo): Response
    {
        $search = (string) $request->query('q', '');

        return Inertia::render('public/articles', [
            ...$artikel->publicIndex($search),
            'seo' => $seo->resolveForRoute('articles', '/articles', 'Artikel & Panduan Belajar'),
        ]);
    }

    public function show(string $slug, ArtikelAction $artikel, SeoAction $seo): Response
    {
        $article = $artikel->publicShow($slug);

        if ($article === null) {
            abort(404);
        }

        return Inertia::render('public/article-show', [
            'article' => $article,
            'seo' => $seo->resolveForRoute("article:{$article['slug']}", "/articles/{$article['slug']}", $article['title']),
        ]);
    }

    public function store(StoreArticleRequest $request, ArtikelAction $artikel): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        try {
            $article = $artikel->createDraft(
                $actor,
                (string) $request->validated('slug'),
                (string) $request->validated('title'),
                (string) $request->validated('body'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Draft artikel '{$article->slug}' dibuat.");
    }

    public function update(
        UpdateArticleRequest $request,
        Article $article,
        ArtikelAction $artikel,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();

        try {
            $artikel->update(
                $actor,
                $article,
                (string) $request->validated('title'),
                (string) $request->validated('body'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Artikel '{$article->slug}' diperbarui.");
    }

    public function publish(
        PublishArticleRequest $request,
        Article $article,
        ArtikelAction $artikel,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();
        $rawPublishedAt = $request->validated('published_at');
        $publishedAt = is_string($rawPublishedAt) && $rawPublishedAt !== ''
            ? CarbonImmutable::parse($rawPublishedAt, 'UTC')
            : null;

        $artikel->publish($actor, $article, $publishedAt);

        return back()->with('status', "Artikel '{$article->slug}' diterbitkan.");
    }
}
