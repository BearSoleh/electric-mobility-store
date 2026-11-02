<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsCatalogRequests;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class ProductMediaTest extends TestCase
{
    use BuildsCatalogRequests, UsesIsolatedDatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('catalog');
    }

    public function test_jpeg_and_webp_uploads_are_served_with_their_real_mime_types(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        foreach (['jpg' => 'image/jpeg', 'webp' => 'image/webp'] as $extension => $mime) {
            $file = UploadedFile::fake()->createWithContent('image.'.$extension, file_get_contents(base_path('tests/Fixtures/pixel.'.$extension)));
            $this->post('/admin/products', $this->productPayload(['slug' => 'format-'.$extension, 'sku' => 'FORMAT-'.$extension, 'main_image' => $file]))->assertSessionHasNoErrors();
            $product = Product::where('slug', 'format-'.$extension)->firstOrFail();
            $this->get('/product-media/'.$product->id.'/main')->assertOk()->assertHeader('Content-Type', $mime);
        }
    }

    public function test_database_failure_after_image_writes_compensates_only_new_files(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        Storage::disk('catalog')->put('previous-image.png', 'preserve this existing file');
        $event = 'eloquent.creating: '.ProductImage::class;
        Event::listen($event, function (ProductImage $image): void {
            $image->product_id = 999999999;
        });
        try {
            $this->post('/admin/products', $this->productPayload(['main_image' => $this->conceptFile(), 'gallery' => [$this->conceptFile()]]))->assertSessionHasErrors();
        } finally {
            Event::forget($event);
        }
        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('product_images', 0);
        $this->assertSame(['previous-image.png'], Storage::disk('catalog')->allFiles());
    }

    public function test_valid_uploads_replacement_and_gallery_removal_preserve_original_files(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->post('/admin/products', $this->productPayload(['main_image' => $this->conceptFile(), 'gallery' => [$this->conceptFile('gallery.png')]]))->assertSessionHasNoErrors();
        $product = Product::firstOrFail();
        $old = $product->main_image_path;
        $gallery = $product->images()->firstOrFail();
        $this->patch('/admin/products/'.$product->id, $this->productPayload(['main_image' => $this->conceptFile('replacement.png'), 'remove_gallery' => [$gallery->id]]))->assertSessionHasNoErrors();
        $this->assertNotSame($old, $product->fresh()->main_image_path);
        Storage::disk('catalog')->assertExists([$old, $product->fresh()->main_image_path, $gallery->image_path]);
        $this->assertDatabaseMissing('product_images', ['id' => $gallery->id]);
        $this->get('/product-media/'.$product->id.'/main')->assertOk()->assertHeader('Content-Type', 'image/png')->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_invalid_type_size_dimensions_and_excess_gallery_do_not_create_products(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $huge = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jNqkAAAAASUVORK5CYII=');
        $huge = substr_replace($huge, pack('N', 6001), 16, 4);
        $invalids = [
            ['main_image' => UploadedFile::fake()->createWithContent('script.png', '<?php echo 1;')],
            ['main_image' => UploadedFile::fake()->createWithContent('vector.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>')],
            ['main_image' => UploadedFile::fake()->create('huge.png', 2049, 'image/png')],
            ['main_image' => UploadedFile::fake()->createWithContent('wide.png', $huge)],
            ['gallery' => [$this->conceptFile('1.png'), $this->conceptFile('2.png'), $this->conceptFile('3.png')]],
        ];
        foreach ($invalids as $invalid) {
            $this->post('/admin/products', $this->productPayload($invalid))->assertSessionHasErrors();
        }
        $this->assertDatabaseCount('products', 0);
        $this->assertSame([], Storage::disk('catalog')->allFiles());
    }

    public function test_gallery_ownership_and_existing_count_cannot_be_bypassed(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $product = Product::factory()->create();
        $foreign = ProductImage::factory()->create();
        $this->patch('/admin/products/'.$product->id, $this->productPayload(['remove_gallery' => [$foreign->id]]))->assertSessionHasErrors();
        $this->assertDatabaseHas('product_images', ['id' => $foreign->id]);
        ProductImage::factory()->count(2)->create(['product_id' => $product->id]);
        $this->patch('/admin/products/'.$product->id, $this->productPayload(['gallery' => [$this->conceptFile()]]))->assertSessionHasErrors('gallery');
        $this->assertSame(2, $product->images()->count());
        $this->get('/product-media/'.$product->id.'/gallery/'.$foreign->id)->assertNotFound();
    }

    public function test_public_media_enforces_visibility_and_missing_files_return_404(): void
    {
        $product = Product::factory()->create(['main_image_path' => 'products/1/missing.png']);
        $this->get('/product-media/'.$product->id.'/main')->assertNotFound();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->patch('/admin/products/'.$product->id, $this->productPayload(['main_image' => $this->conceptFile(), 'is_active' => '1']))->assertSessionHasNoErrors();
        $this->get('/product-media/'.$product->id.'/main')->assertOk();
        $this->post('/logout');
        $this->get('/product-media/'.$product->id.'/main')->assertOk();
        $product->fresh()->category->update(['is_active' => false]);
        $this->get('/product-media/'.$product->id.'/main')->assertNotFound();
        $product->category->update(['is_active' => true]);
        $product->delete();
        $this->get('/product-media/'.$product->id.'/main')->assertNotFound();
    }

    public function test_disk_failure_rolls_back_new_product_and_keeps_existing_pointer(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $product = Product::factory()->create(['main_image_path' => 'products/old.png']);
        Storage::disk('catalog')->put('products/old.png', 'previous file');
        Storage::disk('catalog')->put('blocked', 'not a directory');
        config(['filesystems.disks.catalog' => ['driver' => 'local', 'root' => Storage::disk('catalog')->path('blocked'), 'throw' => true]]);
        Storage::forgetDisk('catalog');
        $this->post('/admin/products', $this->productPayload(['main_image' => $this->conceptFile()]))->assertSessionHasErrors('images');
        $this->assertDatabaseCount('products', 1);
        $this->patch('/admin/products/'.$product->id, $this->productPayload(['main_image' => $this->conceptFile()]))->assertSessionHasErrors('images');
        $this->assertSame('products/old.png', $product->fresh()->main_image_path);
    }
}
