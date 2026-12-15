<?php

namespace App\Domain\Cms\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\MediaFile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class MediaLibraryAction
{
    /**
     * @var array<string, string>
     */
    public const ALLOWED_MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
    ];

    public const MAX_SIZE_BYTES = 5_242_880; // 5 MiB

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function upload(User $actor, UploadedFile $file, string $visibility = 'private'): MediaFile
    {
        if (! in_array($visibility, ['private', 'public'], true)) {
            throw new InvalidArgumentException('Visibility media harus private atau public.');
        }

        $realPath = $file->getRealPath();
        if ($realPath === false || ! is_file($realPath)) {
            throw new InvalidArgumentException('File unggahan tidak valid.');
        }

        $mime = (string) $file->getMimeType();
        if (! isset(self::ALLOWED_MIME_EXTENSIONS[$mime])) {
            throw new InvalidArgumentException("Tipe file '{$mime}' tidak diizinkan.");
        }

        $sizeBytes = (int) $file->getSize();
        if ($sizeBytes <= 0 || $sizeBytes > self::MAX_SIZE_BYTES) {
            throw new InvalidArgumentException('Ukuran file harus antara 1 byte dan 5 MB.');
        }

        $sha256 = hash_file('sha256', $realPath);
        if ($sha256 === false) {
            throw new RuntimeException('Gagal menghitung checksum SHA-256 file.');
        }

        $disk = $visibility === 'public' ? 'public' : 'local';
        $extension = self::ALLOWED_MIME_EXTENSIONS[$mime];
        $directory = 'cms/media/'.now('UTC')->format('Y/m');
        $filename = strtolower((string) Str::ulid()).'.'.$extension;
        $storedPath = $file->storeAs($directory, $filename, $disk);

        if ($storedPath === false) {
            throw new RuntimeException('Gagal menyimpan file media ke penyimpanan.');
        }

        try {
            return DB::transaction(function () use ($actor, $disk, $storedPath, $mime, $sizeBytes, $sha256, $visibility): MediaFile {
                $media = MediaFile::query()->create([
                    'owner_id' => $actor->id,
                    'disk' => $disk,
                    'path' => $storedPath,
                    'mime' => $mime,
                    'size_bytes' => $sizeBytes,
                    'sha256' => $sha256,
                    'visibility' => $visibility,
                ]);

                $this->audit->log(
                    action: 'm02.media.uploaded',
                    resourceType: 'media_file',
                    resourceId: $media->id,
                    actor: $actor,
                    metadata: [
                        'disk' => $disk,
                        'mime' => $mime,
                        'size_bytes' => $sizeBytes,
                        'visibility' => $visibility,
                    ],
                );

                return $media;
            });
        } catch (\Throwable $e) {
            Storage::disk($disk)->delete($storedPath);

            throw $e;
        }
    }

    public function delete(User $actor, MediaFile $media): void
    {
        if ($media->banners()->exists()) {
            throw new InvalidArgumentException('Media masih digunakan oleh banner aktif/terjadwal dan tidak dapat dihapus.');
        }

        $disk = $media->disk;
        $path = $media->path;
        $mediaId = $media->id;

        DB::transaction(function () use ($actor, $media, $mediaId, $disk, $path): void {
            $media->delete();

            $this->audit->log(
                action: 'm02.media.deleted',
                resourceType: 'media_file',
                resourceId: $mediaId,
                actor: $actor,
                metadata: [
                    'disk' => $disk,
                    'path' => $path,
                ],
            );
        });

        Storage::disk($disk)->delete($path);
    }
}
