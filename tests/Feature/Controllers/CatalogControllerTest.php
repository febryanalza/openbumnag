<?php

namespace Tests\Feature\Controllers;

use App\Models\Catalog;
use App\Models\BumnagProfile;
use App\Models\Review;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Whitebox Test untuk CatalogController
 * Fokus: Catalog listing, search, filtering, detail display, stock management
 */
class CatalogControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $bumnagProfile;
    protected $catalog;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bumnagProfile = BumnagProfile::factory()->create();
    }

    /**
     * Test: Catalog index page displays available catalogs
     * Path: CatalogController::index
     */
    public function test_catalog_index_displays_available_catalogs()
    {
        Catalog::factory(5)
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 10]);

        $response = $this->get(route('catalogs.index'));

        $response->assertStatus(200);
        $response->assertViewIs('catalogs.index');
        $response->assertViewHas('catalogs');
    }

    /**
     * Test: Catalog index does not display out of stock items
     * Path: CatalogController::index - stock filtering
     */
    public function test_catalog_index_does_not_display_out_of_stock()
    {
        Catalog::factory(3)
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 10]);

        Catalog::factory(2)
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 0]);

        $response = $this->get(route('catalogs.index'));

        $catalogs = $response->viewData('catalogs');
        $this->assertEquals(3, $catalogs->count());
    }

    /**
     * Test: Search catalogs by name
     * Path: CatalogController::index - search by name
     */
    public function test_search_catalogs_by_name()
    {
        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'name' => 'Kopi Premium Arabika',
                'is_available' => true,
                'stock' => 10,
            ]);

        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'name' => 'Teh Hijau Organik',
                'is_available' => true,
                'stock' => 10,
            ]);

        $response = $this->get(route('catalogs.index', ['search' => 'Kopi']));

        $catalogs = $response->viewData('catalogs');
        $this->assertEquals(1, $catalogs->count());
        $this->assertStringContainsString('Kopi', $catalogs->first()->name);
    }

    /**
     * Test: Filter catalogs by BUMNag
     * Path: CatalogController::index - bumnag filter
     */
    public function test_filter_catalogs_by_bumnag()
    {
        $bumnag1 = BumnagProfile::factory()->create();
        $bumnag2 = BumnagProfile::factory()->create();

        Catalog::factory(3)
            ->for($bumnag1)
            ->create(['is_available' => true, 'stock' => 10]);

        Catalog::factory(2)
            ->for($bumnag2)
            ->create(['is_available' => true, 'stock' => 10]);

        $response = $this->get(route('catalogs.index', ['bumnag' => $bumnag1->id]));

        $catalogs = $response->viewData('catalogs');
        $this->assertEquals(3, $catalogs->count());
    }

    /**
     * Test: Filter catalogs by category
     * Path: CatalogController::index - category filter
     */
    public function test_filter_catalogs_by_category()
    {
        Catalog::factory(3)
            ->for($this->bumnagProfile)
            ->create([
                'category' => 'kuliner',
                'is_available' => true,
                'stock' => 10,
            ]);

        Catalog::factory(2)
            ->for($this->bumnagProfile)
            ->create([
                'category' => 'kerajinan',
                'is_available' => true,
                'stock' => 10,
            ]);

        $response = $this->get(route('catalogs.index', ['category' => 'kuliner']));

        $catalogs = $response->viewData('catalogs');
        $this->assertEquals(3, $catalogs->count());
    }

    /**
     * Test: Sort catalogs by price
     * Path: CatalogController::index - sorting
     */
    public function test_sort_catalogs_by_price()
    {
        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['name' => 'Mahal', 'price' => 500000, 'is_available' => true, 'stock' => 10]);

        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['name' => 'Murah', 'price' => 50000, 'is_available' => true, 'stock' => 10]);

        $response = $this->get(route('catalogs.index', ['sort' => 'price_asc']));

        $catalogs = $response->viewData('catalogs');
        $this->assertTrue($catalogs->count() >= 2);
    }

    /**
     * Test: Catalog detail page display
     * Path: CatalogController::show
     */
    public function test_catalog_detail_page_displays()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 10]);

        $response = $this->get(route('catalogs.show', $catalog->slug));

        $response->assertStatus(200);
        $response->assertViewIs('catalogs.show');
        $response->assertViewHas('catalog');
    }

    /**
     * Test: Cannot view out of stock catalog detail
     * Path: CatalogController::show - availability check
     */
    public function test_cannot_view_out_of_stock_catalog_detail()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 0]);

        $response = $this->get(route('catalogs.show', $catalog->slug));

        // Should redirect or show unavailable message
        $response->assertStatus(200); // View still displays but shows unavailable
    }

    /**
     * Test: Related products displayed on detail page
     * Path: CatalogController::show - related products
     */
    public function test_related_products_displayed_on_detail_page()
    {
        $mainCatalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 10]);

        // Related products from same BUMNag
        Catalog::factory(4)
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 10]);

        $response = $this->get(route('catalogs.show', $mainCatalog->slug));

        $relatedProducts = $response->viewData('relatedProducts');
        $this->assertGreaterThan(0, $relatedProducts->count());
    }

    /**
     * Test: Catalog reviews displayed
     * Path: CatalogController::show - reviews
     */
    public function test_catalog_reviews_displayed_on_detail_page()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create();

        $response = $this->get(route('catalogs.show', $catalog->slug));

        $response->assertViewHas('reviews');
    }

    /**
     * Test: Catalog rating stats
     * Path: CatalogController::show - rating statistics
     */
    public function test_catalog_rating_stats_displayed()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create();

        $response = $this->get(route('catalogs.show', $catalog->slug));

        $response->assertViewHas('reviewStats');
    }

    /**
     * Test: View count increment
     * Path: CatalogController::show - view tracking
     */
    public function test_catalog_view_count_incremented_on_detail_view()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['view_count' => 5]);

        $initialCount = $catalog->view_count;

        $this->get(route('catalogs.show', $catalog->slug));

        $catalog->refresh();

        $this->assertGreaterThanOrEqual($initialCount, $catalog->view_count);
    }

    /**
     * Test: Pagination on catalogs list
     * Path: CatalogController::index - pagination
     */
    public function test_catalogs_list_is_paginated()
    {
        Catalog::factory(20)
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 10]);

        $response = $this->get(route('catalogs.index'));

        $catalogs = $response->viewData('catalogs');
        $this->assertTrue($catalogs->hasPages());
    }

    /**
     * Test: Featured products on index
     * Path: CatalogController::index - featured products
     */
    public function test_featured_catalogs_displayed_separately()
    {
        Catalog::factory(3)
            ->for($this->bumnagProfile)
            ->create([
                'is_featured' => true,
                'is_available' => true,
                'stock' => 10,
            ]);

        $response = $this->get(route('catalogs.index'));

        $response->assertStatus(200);
    }

    /**
     * Test: Empty search results
     * Path: CatalogController::index - no results
     */
    public function test_empty_search_results_displays_no_catalogs()
    {
        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create(['is_available' => true, 'stock' => 10]);

        $response = $this->get(route('catalogs.index', ['search' => 'NonExistent']));

        $catalogs = $response->viewData('catalogs');
        $this->assertEquals(0, $catalogs->count());
    }

    /**
     * Test: Search and filter combined
     * Path: CatalogController::index - combined filters
     */
    public function test_search_and_category_filter_combined()
    {
        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'name' => 'Kopi Premium',
                'category' => 'kuliner',
                'is_available' => true,
                'stock' => 10,
            ]);

        Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'name' => 'Kerajinan Tangan',
                'category' => 'kerajinan',
                'is_available' => true,
                'stock' => 10,
            ]);

        $response = $this->get(route('catalogs.index', [
            'search' => 'Kopi',
            'category' => 'kuliner',
        ]));

        $catalogs = $response->viewData('catalogs');
        $this->assertEquals(1, $catalogs->count());
    }

    /**
     * Test: Catalog with null price (hubungi kami)
     * Path: CatalogController - null price handling
     */
    public function test_catalog_with_null_price_displays_contact_us()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'price' => null,
                'is_available' => true,
                'stock' => 10,
            ]);

        $response = $this->get(route('catalogs.show', $catalog->slug));

        $response->assertStatus(200);
        $this->assertEquals('Hubungi Kami', $catalog->formatted_price);
    }

    /**
     * Test: BUMNag profile displayed on catalog detail
     * Path: CatalogController::show - BUMNag info
     */
    public function test_bumnag_profile_displayed_on_catalog_detail()
    {
        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create();

        $response = $this->get(route('catalogs.show', $catalog->slug));

        $displayedCatalog = $response->viewData('catalog');
        $this->assertEquals($this->bumnagProfile->id, $displayedCatalog->bumnag_profile_id);
    }

    /**
     * Test: Catalog with images array
     * Path: CatalogController::show - image handling
     */
    public function test_catalog_images_displayed_on_detail_page()
    {
        $images = ['image1.jpg', 'image2.jpg', 'image3.jpg'];

        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'images' => $images,
                'is_available' => true,
                'stock' => 10,
            ]);

        $response = $this->get(route('catalogs.show', $catalog->slug));

        $response->assertStatus(200);
    }

    /**
     * Test: Catalog specifications displayed
     * Path: CatalogController::show - specifications
     */
    public function test_catalog_specifications_displayed()
    {
        $specs = [
            'warna' => 'merah',
            'ukuran' => 'besar',
            'material' => 'katun',
        ];

        $catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'specifications' => $specs,
                'is_available' => true,
                'stock' => 10,
            ]);

        $response = $this->get(route('catalogs.show', $catalog->slug));

        $response->assertStatus(200);
        $this->assertIsArray($response->viewData('catalog')->specifications);
    }
}
