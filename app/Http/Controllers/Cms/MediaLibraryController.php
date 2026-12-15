<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\MediaLibraryAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\UploadMediaRequest;
use App\Models\MediaFile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaLibraryController extends Controller
{
    public function store(UploadMediaRequest $request, MediaLibraryAction $mediaLibrary): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        /** @var UploadedFile $file */
        $file = $request->file('file');

        try {
            $media = $mediaLibrary->upload(
                $actor,
                $file,
                (string) $request->validated('visibility'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Aset media '{$media->path}' diunggah ({$media->visibility}).");
    }

    public function show(MediaFile $media): StreamedResponse
    {
        Gate::authorize('m02.media-library');

        $disk = Storage::disk($media->disk);
        if (! $disk->exists($media->path)) {
            abort(404);
        }

        return $disk->response($media->path, basename($media->path), [
            'Content-Type' => $media->mime,
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(MediaFile $media, MediaLibraryAction $mediaLibrary): RedirectResponse
    {
        Gate::authorize('m02.media-library');

        /** @var User $actor */
        $actor = request()->user();

        try {
            $mediaLibrary->delete($actor, $media);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Aset media dihapus.');
    }
}
