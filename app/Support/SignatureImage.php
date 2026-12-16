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

        $normalized = $this->normalizeOnWhiteBackground($image->get(), $mime);
        $path = 'signatures/uploaded/'.Str::uuid().'.'.$extension;
        if (! Storage::disk('public')->put($path, $normalized)) {
            throw new RuntimeException('Gagal menyimpan gambar tanda tangan.');
        }

        return $path;
    }

    public function storeDataUrl(string $dataUrl, string $source = 'digital'): string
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
        $normalized = $this->normalizeOnWhiteBackground($binary, $image['mime']);
        $directory = $source === 'uploaded' ? 'uploaded' : 'digital';
        $path = 'signatures/'.$directory.'/'.Str::uuid().'.'.$extension;
        if (! Storage::disk('public')->put($path, $normalized)) {
            throw new RuntimeException('Gagal menyimpan gambar tanda tangan.');
        }

        return $path;
    }

    public function pdfSource(string $path): string
    {
        if (str_starts_with($path, 'signatures/uploaded/') || str_starts_with($path, 'signatures/digital/')) {
            return Storage::disk('public')->path($path);
        }

        $binary = Storage::disk('public')->get($path);
        $image = getimagesizefromstring($binary);
        if ($image === false) {
            throw new RuntimeException('Gambar tanda tangan yang tersimpan tidak dapat dibaca.');
        }

        $normalized = $this->normalizeOnWhiteBackground($binary, $image['mime']);

        return 'data:'.$image['mime'].';base64,'.base64_encode($normalized);
    }

    private function normalizeOnWhiteBackground(string $binary, string $mime): string
    {
        if (! function_exists('imagecreatefromstring')) {
            throw new RuntimeException('Ekstensi GD diperlukan untuk memproses tanda tangan.');
        }

        $source = @imagecreatefromstring($binary);
        if ($source === false) {
            throw ValidationException::withMessages([
                'signature_upload' => 'Gambar tanda tangan tidak dapat dibaca.',
            ]);
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $background = [0.0, 0.0, 0.0];
        foreach ([[0, 0], [$width - 1, 0], [0, $height - 1], [$width - 1, $height - 1]] as [$x, $y]) {
            $color = $this->opaqueColorAt($source, $x, $y);
            foreach ($color as $channel => $value) {
                $background[$channel] += $value / 4;
            }
        }

        $destination = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($destination, 255, 255, 255);
        imagefill($destination, 0, 0, $white);
        $normalizeGrayBackground = array_sum($background) / 3 >= 100;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $color = $this->opaqueColorAt($source, $x, $y);
                if ($normalizeGrayBackground) {
                    foreach ($color as $channel => $value) {
                        $color[$channel] = min(255, (int) round($value * 255 / max(1, $background[$channel])));
                    }
                }

                imagesetpixel($destination, $x, $y, ($color[0] << 16) | ($color[1] << 8) | $color[2]);
            }
        }

        imagedestroy($source);
        ob_start();
        $written = $mime === 'image/jpeg'
            ? imagejpeg($destination, null, 92)
            : imagepng($destination, null, 6);
        $output = ob_get_clean();
        imagedestroy($destination);

        if (! $written || $output === false) {
            throw new RuntimeException('Gagal memproses gambar tanda tangan.');
        }

        return $output;
    }

    private function opaqueColorAt(\GdImage $image, int $x, int $y): array
    {
        $color = imagecolorsforindex($image, imagecolorat($image, $x, $y));
        $opacity = (127 - $color['alpha']) / 127;

        return [
            (int) round($color['red'] * $opacity + 255 * (1 - $opacity)),
            (int) round($color['green'] * $opacity + 255 * (1 - $opacity)),
            (int) round($color['blue'] * $opacity + 255 * (1 - $opacity)),
        ];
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
