<?php

namespace Tests\Unit\Services;

use App\Services\CacheService;
use App\Models\Setting;
use App\Models\Permission;
use App\Models\News;
use App\Models\Catalog;
use App\Models\Promotion;
use Tests\TestCase;
use Illuminate\Support\Facades\Cache;

/**
 * Whitebox Test untuk CacheService
 * Fokus: Caching strategy, cache invalidation, performance optimization
 */
class CacheServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    /**
     * Test: CacheService dapat get all settings
     * Path: getAllSettings method
     */
    public function test_get_all_settings_returns_array()
    {
        // Create test settings
        Setting::create([
            'key' => 'site_name',
            'value' => 'BUMNag Test',
            'type' => 'text',
        ]);

        $settings = CacheService::getAllSettings();

        $this->assertIsArray($settings);
        $this->assertArrayHasKey('site_name', $settings);
    }

    /**
     * Test: Get single setting dengan cache
     * Path: getSetting method
     */
    public function test_get_single_setting_from_cache()
    {
        Setting::create([
            'key' => 'test_key',
            'value' => 'test_value',
            'type' => 'text',
        ]);

        $setting = CacheService::getSetting('test_key');

        $this->assertEquals('test_value', $setting);
    }

    /**
     * Test: Get setting dengan default value
     * Path: getSetting default parameter
     */
    public function test_get_setting_returns_default_when_not_found()
    {
        $setting = CacheService::getSetting('non_existent', 'default_value');

        $this->assertEquals('default_value', $setting);
    }

    /**
     * Test: Setting boolean casting
     * Path: castSettingValue method - boolean type
     */
    public function test_setting_boolean_casting()
    {
        Setting::create([
            'key' => 'enable_feature',
            'value' => '1',
            'type' => 'boolean',
        ]);

        Cache::flush();
        $settings = CacheService::getAllSettings();

        $this->assertTrue($settings['enable_feature']);
    }

    /**
     * Test: Setting number casting
     * Path: castSettingValue method - number type
     */
    public function test_setting_number_casting()
    {
        Setting::create([
            'key' => 'max_items',
            'value' => '100',
            'type' => 'number',
        ]);

        Cache::flush();
        $settings = CacheService::getAllSettings();

        $this->assertIsFloat($settings['max_items']);
        $this->assertEquals(100.0, $settings['max_items']);
    }

    /**
     * Test: Setting JSON casting
     * Path: castSettingValue method - json type
     */
    public function test_setting_json_casting()
    {
        $jsonData = ['color' => 'blue', 'size' => 'large'];
        Setting::create([
            'key' => 'style_config',
            'value' => json_encode($jsonData),
            'type' => 'json',
        ]);

        Cache::flush();
        $settings = CacheService::getAllSettings();

        $this->assertIsArray($settings['style_config']);
        $this->assertEquals('blue', $settings['style_config']['color']);
    }

    /**
     * Test: Cache TTL configuration
     * Path: CACHE_TTL constant
     */
    public function test_cache_ttl_is_defined()
    {
        $ttl = CacheService::CACHE_TTL;

        $this->assertIsInt($ttl);
        $this->assertGreaterThan(0, $ttl);
    }

    /**
     * Test: Short cache TTL untuk frequently changing data
     * Path: SHORT_CACHE_TTL constant
     */
    public function test_short_cache_ttl_is_defined()
    {
        $shortTtl = CacheService::SHORT_CACHE_TTL;

        $this->assertIsInt($shortTtl);
        $this->assertLessThan(CacheService::CACHE_TTL, $shortTtl);
    }

    /**
     * Test: Get grouped permissions
     * Path: getGroupedPermissions method
     */
    public function test_get_grouped_permissions_returns_collection()
    {
        // Create test permissions
        Permission::create(['name' => 'news.create']);
        Permission::create(['name' => 'news.edit']);
        Permission::create(['name' => 'promotion.view']);

        $permissions = CacheService::getGroupedPermissions();

        $this->assertIsObject($permissions);
    }

    /**
     * Test: Homepage settings cache
     * Path: getHomepageSettings method
     */
    public function test_get_homepage_settings()
    {
        // Create test settings
        Setting::create([
            'key' => 'homepage_title',
            'value' => 'Welcome to BUMNag',
            'type' => 'text',
        ]);

        // Method should exist
        $this->assertTrue(method_exists(CacheService::class, 'getHomepageSettings'));
    }

    /**
     * Test: Cache invalidation behavior
     * Path: Cache lifecycle
     */
    public function test_cache_is_stored_and_retrieved()
    {
        Setting::create([
            'key' => 'cache_test',
            'value' => 'cached_value',
            'type' => 'text',
        ]);

        $settings1 = CacheService::getAllSettings();
        $settings2 = CacheService::getAllSettings();

        // Both should be identical (from cache second time)
        $this->assertEquals($settings1['cache_test'], $settings2['cache_test']);
    }

    /**
     * Test: Multiple settings retrieval
     * Path: getAllSettings with multiple entries
     */
    public function test_get_all_settings_with_multiple_entries()
    {
        Setting::create(['key' => 'setting1', 'value' => 'value1', 'type' => 'text']);
        Setting::create(['key' => 'setting2', 'value' => 'value2', 'type' => 'text']);
        Setting::create(['key' => 'setting3', 'value' => 'value3', 'type' => 'text']);

        $settings = CacheService::getAllSettings();

        $this->assertCount(3, $settings);
    }

    /**
     * Test: Setting value type conversion
     * Path: castSettingValue method - text fallback
     */
    public function test_setting_text_casting()
    {
        Setting::create([
            'key' => 'text_setting',
            'value' => 'This is text',
            'type' => 'text',
        ]);

        Cache::flush();
        $settings = CacheService::getAllSettings();

        $this->assertIsString($settings['text_setting']);
        $this->assertEquals('This is text', $settings['text_setting']);
    }

    /**
     * Test: Cache service handles empty settings
     * Path: getAllSettings with no entries
     */
    public function test_get_all_settings_with_no_entries()
    {
        Cache::flush();
        $settings = CacheService::getAllSettings();

        $this->assertIsArray($settings);
    }
}
