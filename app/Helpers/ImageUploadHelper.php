<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ImageUploadHelper
{
    public static function save(?UploadedFile $file, string $folder, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $storedPath = $file->store($folder, 'public');
        if ($storedPath === false) {
            throw new RuntimeException('Gagal menyimpan foto yang diunggah.');
        }

        self::delete($oldPath);

        return 'storage/'.$storedPath;
    }

    public static function delete(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        // Hapus jika file tersimpan di storage/app/public (prefix storage/)
        if (str_starts_with($relativePath, 'storage/')) {
            $diskPath = substr($relativePath, strlen('storage/'));
            if (Storage::disk('public')->exists($diskPath)) {
                Storage::disk('public')->delete($diskPath);
            }

            return;
        }

        // Kompatibilitas hapus file lama yang masih di public/uploads/...
        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
