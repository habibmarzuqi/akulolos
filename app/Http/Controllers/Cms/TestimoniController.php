<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\TestimoniAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\ModerateTestimonialRequest;
use App\Http\Requests\Cms\StoreTestimonialRequest;
use App\Models\Page;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;

class TestimoniController extends Controller
{
    public function submit(StoreTestimonialRequest $request, TestimoniAction $testimoni): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        try {
            $testimoni->submitDraft(
                $actor,
                (string) $request->validated('author_name'),
                (string) $request->validated('program_label'),
                (string) $request->validated('quote'),
                (int) $request->validated('rating'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Testimoni dikirim untuk moderasi.');
    }

    public function storeAdmin(StoreTestimonialRequest $request, TestimoniAction $testimoni): RedirectResponse
    {
        Gate::authorize('m02.testimoni');

        /** @var User $actor */
        $actor = $request->user();

        try {
            $testimoni->submitDraft(
                $actor,
                (string) $request->validated('author_name'),
                (string) $request->validated('program_label'),
                (string) $request->validated('quote'),
                (int) $request->validated('rating'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Draft testimoni berhasil ditambahkan.');
    }

    public function moderate(
        ModerateTestimonialRequest $request,
        Page $page,
        TestimoniAction $testimoni,
    ): RedirectResponse {
        /** @var User $moderator */
        $moderator = $request->user();
        $note = $request->validated('note');

        try {
            $testimoni->moderate(
                $moderator,
                $page,
                (string) $request->validated('decision'),
                is_string($note) ? $note : null,
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Status moderasi testimoni diperbarui.');
    }
}
