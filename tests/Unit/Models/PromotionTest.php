<?php

namespace Tests\Unit\Models;

use App\Models\Promotion;
use App\Models\Category;
use App\Models\User;
use Tests\TestCase;
use Carbon\Carbon;

/**
 * Whitebox Test untuk Model Promotion
 * Fokus: Slug generation, date validation, scopes, status handling
 */
class PromotionTest extends TestCase
{
    protected $user;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->category = Category::factory()->create();
    }

    /**
     * Test: Promotion dapat dibuat dengan atribut yang valid
     * Path: Promotion creation dengan boot function
     */
    public function test_promotion_can_be_created_with_valid_attributes()
    {
        $data = [
            'category_id' => $this->category->id,
            'user_id' => $this->user->id,
            'title' => 'Promosi Diskon Emas',
            'description' => 'Dapatkan diskon hingga 50%',
            'original_price' => 1000000,
            'discount_price' => 500000,
            'discount_percentage' => 50,
            'promotion_type' => 'product',
            'status' => 'active',
        ];

        $promotion = Promotion::create($data);

        $this->assertDatabaseHas('promotions', [
            'title' => 'Promosi Diskon Emas',
        ]);

        $this->assertInstanceOf(Promotion::class, $promotion);
    }

    /**
     * Test: Slug di-generate otomatis dari title
     * Path: Boot function, slug generation
     */
    public function test_promotion_slug_is_generated_from_title()
    {
        $promotion = Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'Promosi Spesial Akhir Tahun',
            'description' => 'Test',
            'status' => 'active',
        ]);

        $this->assertNotNull($promotion->slug);
        $this->assertStringContainsString('promosi', $promotion->slug);
    }

    /**
     * Test: User ID otomatis di-set dari auth jika tidak disediakan
     * Path: Boot function, auth check
     */
    public function test_promotion_user_id_is_set_from_auth()
    {
        $this->actingAs($this->user);

        $promotion = Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'Test Promotion',
            'description' => 'Test',
            'status' => 'active',
        ]);

        $this->assertEquals($this->user->id, $promotion->user_id);
    }

    /**
     * Test: Scope 'active' hanya mengembalikan promosi yang aktif dan dalam periode waktu
     * Path: scopeActive with date validation
     */
    public function test_scope_active_returns_only_active_promotions()
    {
        // Active promotion
        Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'Active Promo',
            'description' => 'Test',
            'status' => 'active',
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
        ]);

        // Expired promotion
        Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'Expired Promo',
            'description' => 'Test',
            'status' => 'active',
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDay(),
        ]);

        // Not started promotion
        Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'Future Promo',
            'description' => 'Test',
            'status' => 'active',
            'start_date' => now()->addDay(),
        ]);

        $active = Promotion::active()->get();

        $this->assertEquals(1, $active->count());
        $this->assertEquals('Active Promo', $active->first()->title);
    }

    /**
     * Test: Scope 'active' dengan null end_date berarti no expiry
     * Path: scopeActive with null date handling
     */
    public function test_scope_active_with_null_end_date_means_no_expiry()
    {
        Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'No Expiry Promo',
            'description' => 'Test',
            'status' => 'active',
            'end_date' => null,
        ]);

        $active = Promotion::active()->get();

        $this->assertEquals(1, $active->count());
    }

    /**
     * Test: Featured scope
     * Path: scopeFeatured
     */
    public function test_scope_featured_returns_only_featured_promotions()
    {
        Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'Featured Promo',
            'description' => 'Test',
            'status' => 'active',
            'is_featured' => true,
        ]);

        Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'Not Featured Promo',
            'description' => 'Test',
            'status' => 'active',
            'is_featured' => false,
        ]);

        $featured = Promotion::featured()->get();

        $this->assertEquals(1, $featured->count());
        $this->assertTrue($featured->first()->is_featured);
    }

    /**
     * Test: Discount percentage calculation
     * Path: Discount calculation logic
     */
    public function test_promotion_discount_percentage_validation()
    {
        // Test valid discount
        $promotion = Promotion::create([
            'category_id' => $this->category->id,
            'title' => 'Test Promo',
            'description' => 'Test',
            'original_price' => 1000000,
            'discount_price' => 500000,
            'discount_percentage' => 50,
            'status' => 'active',
        ]);

        // Verify discount percentage is stored
        $this->assertEquals(50, $promotion->discount_percentage);
    }

    /**
     * Test: Promotion dapat memiliki berbagai tipe
     * Path: promotion_type validation
     */
    public function test_promotion_can_have_different_types()
    {
        $types = ['product', 'service', 'event', 'package'];

        foreach ($types as $type) {
            $promotion = Promotion::create([
                'category_id' => $this->category->id,
                'title' => "Test {$type}",
                'description' => 'Test',
                'promotion_type' => $type,
                'status' => 'active',
            ]);

            $this->assertEquals($type, $promotion->promotion_type);
        }
    }

    /**
     * Test: Promotion related dengan Category
     * Path: BelongsTo relationship
     */
    public function test_promotion_belongs_to_category()
    {
        $promotion = Promotion::factory()
            ->for($this->category)
            ->create();

        $this->assertInstanceOf(Category::class, $promotion->category);
        $this->assertEquals($this->category->id, $promotion->category->id);
    }

    /**
     * Test: Promotion related dengan User
     * Path: BelongsTo relationship
     */
    public function test_promotion_belongs_to_user()
    {
        $promotion = Promotion::factory()
            ->for($this->user)
            ->create();

        $this->assertInstanceOf(User::class, $promotion->user);
        $this->assertEquals($this->user->id, $promotion->user->id);
    }

    /**
     * Test: Promotion dapat di-soft-delete
     * Path: SoftDeletes trait
     */
    public function test_promotion_can_be_soft_deleted()
    {
        $promotion = Promotion::factory()->create();

        $promotion->delete();

        $this->assertSoftDeleted('promotions', [
            'id' => $promotion->id,
        ]);
    }

    /**
     * Test: Promotion dapat di-restore setelah soft-delete
     * Path: SoftDeletes restore
     */
    public function test_promotion_can_be_restored_after_soft_delete()
    {
        $promotion = Promotion::factory()->create();
        $promotion->delete();

        $promotion->restore();

        $this->assertDatabaseHas('promotions', [
            'id' => $promotion->id,
            'deleted_at' => null,
        ]);
    }

    /**
     * Test: Casts untuk date dan decimal
     * Path: $casts property
     */
    public function test_promotion_casts_data_types_correctly()
    {
        $promotion = Promotion::factory()->create([
            'original_price' => 1000000,
            'discount_price' => 500000,
            'start_date' => now(),
            'end_date' => now()->addDay(),
        ]);

        $promotion->refresh();

        $this->assertInstanceOf(\Carbon\Carbon::class, $promotion->start_date);
        $this->assertInstanceOf(\Carbon\Carbon::class, $promotion->end_date);
        $this->assertIsFloat($promotion->original_price);
        $this->assertIsFloat($promotion->discount_price);
    }

    /**
     * Test: Promotion dengan images array
     * Path: Array casting
     */
    public function test_promotion_images_casts_to_array()
    {
        $images = ['image1.jpg', 'image2.jpg', 'image3.jpg'];

        $promotion = Promotion::factory()->create([
            'images' => $images,
        ]);

        $promotion->refresh();

        $this->assertIsArray($promotion->images);
        $this->assertEquals(3, count($promotion->images));
    }
}
