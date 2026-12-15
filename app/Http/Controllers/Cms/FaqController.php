<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\FaqAction;
use App\Domain\Cms\Actions\SeoAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\PublishFaqCategoryRequest;
use App\Http\Requests\Cms\SaveFaqCategoryDraftRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class FaqController extends Controller
{
    public function index(Request $request, FaqAction $faq, SeoAction $seo): Response
    {
        $search = (string) $request->query('q', '');
        $category = (string) $request->query('category', '');

        return Inertia::render('public/faq', [
            ...$faq->publicFaqs($search, $category),
            'seo' => $seo->resolveForRoute('faq', '/faq', 'Pusat Bantuan & FAQ'),
        ]);
    }

    public function saveDraft(
        SaveFaqCategoryDraftRequest $request,
        string $category,
        FaqAction $faq,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();
        /** @var list<array{question: string, answer: string}> $items */
        $items = $request->validated('items');

        try {
            $faq->saveDraft($actor, $category, (string) $request->validated('title'), $items);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Draft kategori FAQ '{$category}' disimpan.");
    }

    public function publish(
        PublishFaqCategoryRequest $request,
        string $category,
        FaqAction $faq,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();
        $rawPublishedAt = $request->validated('published_at');
        $publishedAt = is_string($rawPublishedAt) && $rawPublishedAt !== ''
            ? CarbonImmutable::parse($rawPublishedAt, 'UTC')
            : null;

        try {
            $faq->publish($actor, $category, $publishedAt);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Kategori FAQ '{$category}' diterbitkan.");
    }
}
