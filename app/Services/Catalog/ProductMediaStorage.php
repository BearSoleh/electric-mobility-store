<?php

namespace App\Services\Catalog;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductMediaStorage
{
    public function store(UploadedFile $file, int $productId): string
    {
        $extension = match ($file->getMimeType()) {
            'image/png' => 'png','image/jpeg' => 'jpg','image/webp' => 'webp',default => throw new \InvalidArgumentException('Unsupported image type.')
        };

        return Storage::disk('catalog')->putFileAs('products/'.$productId, $file, Str::uuid().'.'.$extension);
    }

    public function response(string $storedPath): BinaryFileResponse
    {
        abort_unless(preg_match('#^products/[1-9][0-9]*/[a-zA-Z0-9-]+\.(png|jpg|jpeg|webp)$#D', $storedPath), 404);
        $disk = Storage::disk('catalog');
        abort_unless($disk->exists($storedPath), 404);
        $mime = $disk->mimeType($storedPath);
        abort_unless(in_array($mime, ['image/png', 'image/jpeg', 'image/webp'], true), 404);

        return response()->file($disk->path($storedPath), ['Content-Type' => $mime, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store']);
    }
}
