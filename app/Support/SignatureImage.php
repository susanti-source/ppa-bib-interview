<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final class SignatureImage
{
    private const MAX_BYTES = 2 * 1024 * 1024;

    public function storeUploaded(UploadedFile $image): string
    {
        $mime = $image->getMimeType();
        $extension = $this->extensionForMime($mime);

        if ($image->getSize() > self::MAX_BYTES) {
            throw ValidationException::withMessages([
                'signature_upload' => 'Ukuran tanda tangan maksimal 2 MB.',
            ]);
        }

        $path = 'signatures/' . Str::uuid() . '.' . $extension;
        if (! Storage::disk('public')->putFileAs('signatures', $image, basename($path))) {
            throw new RuntimeException('Gagal menyimpan gambar tanda tangan.');
        }

        return $path;
    }

    public function storeDataUrl(string $dataUrl): string
    {
        if (! preg_match('/\Adata:(image\/(?:png|jpeg));base64,([A-Za-z0-9+\/=]+)\z/', $dataUrl, $matches)) {
            throw ValidationException::withMessages([
                'signature' => 'Format tanda tangan digital tidak valid.',
            ]);
        }

        $binary = base64_decode($matches[2], true);
        $image = $binary === false ? false : getimagesizefromstring($binary);
        if (
            $binary === false
            || strlen($binary) > self::MAX_BYTES
            || $image === false
            || $image['mime'] !== $matches[1]
        ) {
            throw ValidationException::withMessages([
                'signature' => 'Gambar tanda tangan tidak valid atau melebihi 2 MB.',
            ]);
        }

        $extension = $this->extensionForMime($image['mime']);
        $path = 'signatures/' . Str::uuid() . '.' . $extension;
        if (! Storage::disk('public')->put($path, $binary)) {
            throw new RuntimeException('Gagal menyimpan gambar tanda tangan.');
        }

        return $path;
    }

    private function extensionForMime(?string $mime): string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => throw ValidationException::withMessages([
                'signature_upload' => 'Format tanda tangan harus JPG, JPEG, atau PNG.',
            ]),
        };
    }
}
