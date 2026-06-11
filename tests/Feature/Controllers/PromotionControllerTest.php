<?php

namespace Tests\Feature\Controllers;

use App\Models\Promotion;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

/**
 * Whitebox Test untuk PromotionController
 * Fokus: Promotion listing, filtering, search, detail display
 */
class PromotionControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $category;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->category = Category::factory()->create();
        $this->user = User::factory()->create();
    }

    /**
     * Test: Promotion index page displays active promotions
     * Path: PromotionController::index - basic display
     */
    public function test_promotion_index_displays_active_promotions()
    {
        Promotion::factory(5)
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.index'));

        $response->assertStatus(200);
        $response->assertViewIs('promotions.index');
        $response->assertViewHas('promotions');
    }

    /**
     * Test: Promotion index does not display inactive promotions
     * Path: PromotionController::index - status filtering
     */
    public function test_promotion_index_does_not_display_inactive_promotions()
    {
        Promotion::factory(3)
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        Promotion::factory(2)
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'draft']);

        $response = $this->get(route('promotions.index'));

        $promotions = $response->viewData('promotions');
        $this->assertEquals(3, $promotions->count());
    }

    /**
     * Test: Search promotions by title
     * Path: PromotionController::index - search logic
     */
    public function test_search_promotions_by_title()
    {
        Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create([
                'title' => 'Diskon Emas Spesial',
                'status' => 'active',
            ]);

        Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create([
                'title' => 'Promosi Reguler',
                'status' => 'active',
            ]);

        $response = $this->get(route('promotions.index', ['search' => 'Emas']));

        $promotions = $response->viewData('promotions');
        $this->assertEquals(1, $promotions->count());
        $this->assertStringContainsString('Emas', $promotions->first()->title);
    }

    /**
     * Test: Search promotions by description
     * Path: PromotionController::index - search in description
     */
    public function test_search_promotions_by_description()
    {
        Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create([
                'title' => 'Promo 1',
                'description' => 'Diskon khusus untuk produk pilihan',
                'status' => 'active',
            ]);

        Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create([
                'title' => 'Promo 2',
                'description' => 'Penawaran terbatas untuk pelanggan setia',
                'status' => 'active',
            ]);

        $response = $this->get(route('promotions.index', ['search' => 'pelanggan']));

        $promotions = $response->viewData('promotions');
        $this->assertEquals(1, $promotions->count());
    }

    /**
     * Test: Filter promotions by category
     * Path: PromotionController::index - category filter
     */
    public function test_filter_promotions_by_category()
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        Promotion::factory(3)
            ->for($category1)
            ->for($this->user)
            ->create(['status' => 'active']);

        Promotion::factory(2)
            ->for($category2)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.index', ['category' => $category1->id]));

        $promotions = $response->viewData('promotions');
        $this->assertEquals(3, $promotions->count());
    }

    /**
     * Test: Filter promotions by status (active/expired)
     * Path: PromotionController::index - status filter
     */
    public function test_filter_promotions_by_status_active()
    {
        // Active promotion
        Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create([
                'status' => 'active',
                'end_date' => now()->addDay(),
            ]);

        // Expired promotion
        Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create([
                'status' => 'active',
                'end_date' => now()->subDay(),
            ]);

        $response = $this->get(route('promotions.index', ['status' => 'active']));

        $promotions = $response->viewData('promotions');
        $this->assertEquals(1, $promotions->count());
    }

    /**
     * Test: Promotion detail page display
     * Path: PromotionController::show
     */
    public function test_promotion_detail_page_displays()
    {
        $promotion = Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.show', $promotion->slug));

        $response->assertStatus(200);
        $response->assertViewIs('promotions.show');
        $response->assertViewHas('promotion');
    }

    /**
     * Test: Cannot view inactive promotion detail
     * Path: PromotionController::show - status check
     */
    public function test_cannot_view_inactive_promotion_detail()
    {
        $promotion = Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'draft']);

        $response = $this->get(route('promotions.show', $promotion->slug));

        $response->assertStatus(404);
    }

    /**
     * Test: Related promotions displayed on detail page
     * Path: PromotionController::show - related promotions
     */
    public function test_related_promotions_displayed_on_detail_page()
    {
        $mainPromotion = Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        // Related promotions from same category
        Promotion::factory(4)
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.show', $mainPromotion->slug));

        $relatedPromotions = $response->viewData('relatedPromotions');
        $this->assertGreaterThan(0, $relatedPromotions->count());
    }

    /**
     * Test: Promotion reviews displayed
     * Path: PromotionController::show - reviews
     */
    public function test_promotion_reviews_displayed_on_detail_page()
    {
        $promotion = Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.show', $promotion->slug));

        $response->assertViewHas('reviews');
    }

    /**
     * Test: Promotion rating stats
     * Path: PromotionController::show - rating statistics
     */
    public function test_promotion_rating_stats_displayed()
    {
        $promotion = Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.show', $promotion->slug));

        $response->assertViewHas('reviewStats');
    }

    /**
     * Test: Pagination on promotions list
     * Path: PromotionController::index - pagination
     */
    public function test_promotions_list_is_paginated()
    {
        Promotion::factory(15)
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.index'));

        $promotions = $response->viewData('promotions');
        $this->assertTrue($promotions->hasPages());
    }

    /**
     * Test: Search and filter combined
     * Path: PromotionController::index - combined filters
     */
    public function test_search_and_category_filter_combined()
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        Promotion::factory()
            ->for($category1)
            ->for($this->user)
            ->create([
                'title' => 'Diskon Emas Kategori 1',
                'status' => 'active',
            ]);

        Promotion::factory()
            ->for($category2)
            ->for($this->user)
            ->create([
                'title' => 'Diskon Emas Kategori 2',
                'status' => 'active',
            ]);

        $response = $this->get(route('promotions.index', [
            'search' => 'Diskon',
            'category' => $category1->id,
        ]));

        $promotions = $response->viewData('promotions');
        $this->assertEquals(1, $promotions->count());
    }

    /**
     * Test: Settings included in view
     * Path: PromotionController::index - settings
     */
    public function test_homepage_settings_included_in_view()
    {
        Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.index'));

        $response->assertViewHas('settings');
    }

    /**
     * Test: Promotion ordering by creation date
     * Path: PromotionController::index - ordering
     */
    public function test_promotions_ordered_by_latest_first()
    {
        $promotion1 = Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active', 'created_at' => now()->subHour()]);

        $promotion2 = Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active', 'created_at' => now()]);

        $response = $this->get(route('promotions.index'));

        $promotions = $response->viewData('promotions');
        $this->assertEquals($promotion2->id, $promotions->first()->id);
    }

    /**
     * Test: Empty search results
     * Path: PromotionController::index - no results
     */
    public function test_empty_search_results_displays_no_promotions()
    {
        Promotion::factory()
            ->for($this->category)
            ->for($this->user)
            ->create(['status' => 'active']);

        $response = $this->get(route('promotions.index', ['search' => 'NonExistent']));

        $promotions = $response->viewData('promotions');
        $this->assertEquals(0, $promotions->count());
    }
}
