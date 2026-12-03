<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\Inventory\StockInventoryQueryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class StockInventoryQueryServiceTest extends TestCase
{
    use RefreshDatabase;

    private string $originalCacheDefault;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalCacheDefault = (string) config('cache.default');
        Cache::forget('active_users_for_selection');
        Cache::store('file')->forget('active_users_for_selection');
    }

    protected function tearDown(): void
    {
        Cache::store('file')->forget('active_users_for_selection');
        config(['cache.default' => $this->originalCacheDefault]);
        parent::tearDown();
    }

    public function test_cache_disables_class_unserialization_by_default(): void
    {
        $this->assertFalse(config('cache.serializable_classes'));
    }

    public function test_get_active_users_for_selection_caches_plain_arrays_under_serializable_classes_false(): void
    {
        $activeUser = User::factory()->create([
            'employee_name' => 'Active Selection User',
            'employee_id' => '880001',
            'active' => true,
        ]);
        $inactiveUser = User::factory()->create([
            'employee_name' => 'Inactive Selection User',
            'employee_id' => '880002',
            'active' => false,
        ]);

        // Use serialized file cache store so PHP unserialize(..., ['allowed_classes' => false]) runs on cache hit
        config([
            'cache.default' => 'file',
            'cache.serializable_classes' => false,
        ]);
        Cache::forgetDriver('file');

        $service = new StockInventoryQueryService();

        $firstCall = $service->getActiveUsersForSelection();
        $secondCall = $service->getActiveUsersForSelection();

        $this->assertInstanceOf(Collection::class, $firstCall);
        $this->assertInstanceOf(Collection::class, $secondCall);
        $this->assertIsArray(Cache::get('active_users_for_selection'));

        $ids = $secondCall->pluck('id')->all();
        $this->assertContains($activeUser->id, $ids);
        $this->assertNotContains($inactiveUser->id, $ids);
    }
}
