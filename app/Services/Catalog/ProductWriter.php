<?php

namespace App\Services\Catalog;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use League\Flysystem\FilesystemException;
use Throwable;

class ProductWriter
{
    public function __construct(private ProductMediaStorage $media) {}

    public function create(array $data, ?UploadedFile $mainImage, array $gallery): Product
    {
        return $this->write(null, $data, $mainImage, $gallery, []);
    }

    public function update(Product $product, array $data, ?UploadedFile $mainImage, array $gallery, array $removeGalleryIds): Product
    {
        return $this->write($product, $data, $mainImage, $gallery, $removeGalleryIds);
    }

    public function archive(Product $product): void
    {
        $product->delete();
    }

    private function write(?Product $existing, array $data, ?UploadedFile $mainImage, array $gallery, array $removeGalleryIds): Product
    {
        $newPaths = [];
        try {
            return DB::transaction(function () use ($existing, $data, $mainImage, $gallery, $removeGalleryIds, &$newPaths): Product {
                $product = $existing ? Product::whereKey($existing->id)->lockForUpdate()->firstOrFail() : new Product;
                $ids = array_map('intval', $removeGalleryIds);
                if ($ids && (! $product->exists || $product->images()->whereIn('id', $ids)->count() !== count($ids))) {
                    throw ValidationException::withMessages(['remove_gallery' => 'Select only gallery images belonging to this product.']);
                }
                $remaining = $product->exists ? $product->images()->whereNotIn('id', $ids)->count() : 0;
                if ($remaining + count($gallery) > 2) {
                    throw ValidationException::withMessages(['gallery' => 'Keep a maximum of two gallery images. Remove an existing image before adding another.']);
                }
                $product->fill(Arr::only($data, $product->getFillable()))->forceFill(['is_demo' => true, 'sale_status' => 'standard'])->save();
                if ($mainImage) {
                    $path = $this->media->store($mainImage, $product->id);
                    $newPaths[] = $path;
                    $product->forceFill(['main_image_path' => $path])->save();
                }
                if ($ids) {
                    $product->images()->whereIn('id', $ids)->delete();
                }
                $sort = (int) $product->images()->max('sort_order');
                foreach ($gallery as $file) {
                    $path = $this->media->store($file, $product->id);
                    $newPaths[] = $path;
                    $product->images()->create(['image_path' => $path, 'alt_text' => $product->name, 'sort_order' => ++$sort]);
                }

                return $product;
            });
        } catch (Throwable $exception) {
            foreach ($newPaths as $path) {
                try {
                    Storage::disk('catalog')->delete($path);
                } catch (FilesystemException) {
                    report(new \RuntimeException('A new catalog image could not be cleaned up after a failed write.'));
                }
            }
            if ($exception instanceof FilesystemException) {
                throw ValidationException::withMessages(['images' => 'The images could not be saved. Please try again; the product was not changed.']);
            }
            if ($exception instanceof QueryException && (string) $exception->getCode() === '23000') {
                $field = str_contains($exception->getMessage(), 'sku') ? 'sku' : (str_contains($exception->getMessage(), 'slug') ? 'slug' : 'category_id');
                throw ValidationException::withMessages([$field => 'This value conflicts with an existing or changed record. Check it and try again.']);
            }
            throw $exception;
        }
    }
}
