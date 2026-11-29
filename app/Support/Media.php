<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class Media
{
    /**
     * Nama disk aktif untuk foto (lihat config/media.php).
     */
    public static function diskName(): string
    {
        return (string) config('media.disk', 'public');
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(self::diskName());
    }

    /**
     * Simpan file unggahan ke folder tertentu pada disk media sebagai objek publik.
     *
     * storePublicly() mengirim ACL public-read. Bila bucket menonaktifkan ACL
     * (Cloudflare R2 atau S3 dengan Object Ownership "bucket owner enforced"),
     * penyimpanan diulang tanpa ACL dan file tetap publik lewat kebijakan bucket.
     */
    public static function put(UploadedFile $file, string $folder): string
    {
        $disk = self::diskName();
        $path = false;

        try {
            $path = $file->storePublicly($folder, $disk);
        } catch (Throwable) {
            $path = false;
        }

        if (! $path) {
            $path = $file->store($folder, $disk);
        }

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Foto gagal diunggah ke penyimpanan. Periksa konfigurasi disk media.');
        }

        return $path;
    }

    /**
     * URL publik file, atau null bila file tidak ada / disk tidak terjangkau.
     *
     * Foto lama yang masih tersimpan di disk "public" tetap ditemukan walau
     * MEDIA_DISK sudah dialihkan ke object storage.
     */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        foreach (array_unique([self::diskName(), 'public']) as $diskName) {
            try {
                $disk = Storage::disk($diskName);

                if ($disk->exists($path)) {
                    return $disk->url($path);
                }
            } catch (Throwable) {
                continue;
            }
        }

        return null;
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        try {
            self::disk()->delete($path);
        } catch (Throwable) {
            // Abaikan kegagalan hapus agar alur admin tidak terhenti.
        }

        if (self::diskName() !== 'public') {
            try {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            } catch (Throwable) {
                // Abaikan juga bila disk lokal tidak tersedia.
            }
        }
    }
}
