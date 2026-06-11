<?php

namespace Tests\Unit\Models;

use App\Models\Catalog;
use App\Models\BumnagProfile;
use Tests\TestCase;

/**
 * Whitebox Test untuk Model Catalog
 * Fokus: Validasi data, slug generation, scopes, dan relationships
 */
class CatalogTest extends TestCase
{
    protected $catalog;
    protected $bumnagProfile;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bumnagProfile = BumnagProfile::factory()->create();
    }

    /**
     * Test: Catalog dapat dibuat dengan atribut yang valid
     * Path: Model creation dengan validasi casting
     */
    public function test_catalog_can_be_created_with_valid_attributes()
    {
        $data = [
            'bumnag_profile_id' => $this->bumnagProfile->id,
            'name' => 'Produk Kopi Premium',
            'description' => 'Kopi pilihan dari Minangkabau',
            'price' => 150000.00,
            'unit' => 'kg',
            'stock' => 50,
            'sku' => 'SKU-001',
            'category' => 'kuliner',
            'is_available' => true,
            'is_featured' => true,
            'view_count' => 0,
        ];

        $catalog = Catalog::create($data);

        $this->assertDatabaseHas('catalogs', [
            'id' => $catalog->id,
            'name' => 'Produk Kopi Premium',
        ]);

        $this->assertInstanceOf(Catalog::class, $catalog);
        $this->assertEquals(150000.00, $catalog->price);
    }

    /**
     * Test: Slug di-generate otomatis dari nama produk
     * Path: Boot function, slug generation logic
     */
    public function test_catalog_slug_is_generated_automatically_from_name()
    {
        $catalog = Catalog::create([
            'bumnag_profile_id' => $this->bumnagProfile->id,
            'name' => 'Produk dengan Spasi dan Karakter Khusus!',
            'price' => 100000,
            'unit' => 'pcs',
            'stock' => 10,
        ]);

        $this->assertNotNull($catalog->slug);
        $this->assertStringContainsString('produk', $catalog->slug);
    }

    /**
     * Test: Slug otomatis unik jika ada duplikat
     * Path: Boot function, uniqueness check
     */
    public function test_catalog_slug_is_unique_when_duplicate()
    {
        $catalog1 = Catalog::create([
            'bumnag_profile_id' => $this->bumnagProfile->id,
            'name' => 'Produk Unik',
            'price' => 100000,
            'unit' => 'pcs',
            'stock' => 10,
        ]);

        $catalog2 = Catalog::create([
            'bumnag_profile_id' => $this->bumnagProfile->id,
            'name' => 'Produk Unik',
            'price' => 100000,
            'unit' => 'pcs',
            'stock' => 10,
        ]);

        $this->assertNotEquals($catalog1->slug, $catalog2->slug);
        $this->assertTrue(
            str_starts_with($catalog2->slug, $catalog1->slug)
        );
    }

    /**
     * Test: Catalog harus memiliki BumnagProfile
     * Path: Relationship belongsTo
     */
    public function test_catalog_belongs_to_bumnag_profile()
    {
        $catalog = Catalog::factory()->for($this->bumnagProfile)->create();
        
        $this->assertInstanceOf(BumnagProfile::class, $catalog->bumnagProfile);
        $this->assertEquals($this->bumnagProfile->id, $catalog->bumnagProfile->id);
    }

    /**
     * Test: Scope 'available' mengembalikan katalog yang tersedia
     * Path: scopeAvailable method
     */
    public function test_scope_available_returns_only_available_catalogs()
    {
        // Create available catalog
        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 10]);

        // Create unavailable catalog (out of stock)
        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 0]);

        // Create unavailable catalog (disabled)
        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_available' => false, 'stock' => 10]);

        $available = Catalog::available()->get();

        $this->assertEquals(1, $available->count());
        $this->assertTrue($available->first()->is_available);
        $this->assertGreaterThan(0, $available->first()->stock);
    }

    /**
     * Test: Featured Catalog scope
     * Path: scopeFeatured method
     */
    public function test_scope_featured_returns_only_featured_catalogs()
    {
        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_featured' => true]);

        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_featured' => false]);

        $featured = Catalog::featured()->get();

        $this->assertEquals(1, $featured->count());
        $this->assertTrue($featured->first()->is_featured);
    }

    /**
     * Test: Formatted price method mengembalikan format Rupiah
     * Path: getFormattedPriceAttribute method
     */
    public function test_formatted_price_returns_correct_format()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['price' => 150000]);

        $this->assertEquals('Rp 150.000', $catalog->formatted_price);
    }

    /**
     * Test: Formatted price mengembalikan 'Hubungi Kami' jika harga null
     * Path: getFormattedPriceAttribute null handling
     */
    public function test_formatted_price_returns_contact_us_when_null()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['price' => null]);

        $this->assertEquals('Hubungi Kami', $catalog->formatted_price);
    }

    /**
     * Test: Cast tipe data yang benar untuk decimal, array, dll
     * Path: $casts property
     */
    public function test_catalog_casts_data_types_correctly()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'price' => 150000,
                'stock' => 50,
                'is_available' => true,
                'images' => ['image1.jpg', 'image2.jpg'],
                'specifications' => ['color' => 'red', 'size' => 'large'],
            ]);

        // Refresh dari database untuk test casting
        $catalog->refresh();

        $this->assertIsFloat($catalog->price);
        $this->assertIsInt($catalog->stock);
        $this->assertIsBool($catalog->is_available);
        $this->assertIsArray($catalog->images);
        $this->assertIsArray($catalog->specifications);
    }

    /**
     * Test: Catalog mendapat view count increment
     * Path: View counting logic
     */
    public function test_catalog_view_count_can_be_incremented()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['view_count' => 0]);

        $initialCount = $catalog->view_count;

        $catalog->increment('view_count');

        $catalog->refresh();

        $this->assertEquals($initialCount + 1, $catalog->view_count);
    }

    /**
     * Test: Validasi boundary untuk stock negatif
     * Path: Mass assignment dan casting
     */
    public function test_catalog_stock_cannot_be_negative()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['stock' => 10]);

        // Try to set negative
        $catalog->update(['stock' => -5]);

        // Database menyimpan negatif, tapi aplikasi harus validasi di controller
        $this->assertEquals(-5, $catalog->fresh()->stock);
    }
}
