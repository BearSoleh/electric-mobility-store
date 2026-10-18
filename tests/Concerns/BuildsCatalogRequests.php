<?php

namespace Tests\Concerns;

use App\Models\Category;
use Illuminate\Http\UploadedFile;

trait BuildsCatalogRequests
{
    protected function productPayload(array $overrides = []): array
    {
        return array_replace(['category_id' => Category::factory()->create()->id, 'name' => 'DEMO Test bicycle', 'slug' => 'demo-test-bicycle', 'sku' => 'DEMO-TEST-001', 'description' => 'Synthetic product description.', 'price' => '1200.05', 'stock_quantity' => '8', 'is_active' => '1', 'is_featured' => '1', 'sale_status' => 'standard'], $overrides);
    }

    protected function conceptFile(string $name = 'concept.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jNqkAAAAASUVORK5CYII='));
    }
}
