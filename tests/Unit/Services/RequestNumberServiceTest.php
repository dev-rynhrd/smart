<?php

namespace Tests\Unit\Services;

use App\Models\Request\Request as SmartRequest;
use App\Models\User;
use App\Services\RequestNumberService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RequestNumberServiceTest extends TestCase
{
    use RefreshDatabase;

    private RequestNumberService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RequestNumberService();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_generates_chronological_12_char_request_numbers_across_months_and_years(): void
    {
        $user = User::factory()->create();

        Carbon::setTestNow(Carbon::parse('2025-12-20'));
        $dec2025 = $this->service->generate();
        $this->assertEquals('2025-12-0001', $dec2025);
        $this->assertEquals(12, strlen($dec2025));

        SmartRequest::create([
            'request_number' => $dec2025,
            'user_id' => $user->id,
            'approver_id' => $user->id,
            'status' => 'pending',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-01-05'));
        $jan2026First = $this->service->generate();
        $this->assertEquals('2026-01-0001', $jan2026First);
        $this->assertEquals(12, strlen($jan2026First));

        SmartRequest::create([
            'request_number' => $jan2026First,
            'user_id' => $user->id,
            'approver_id' => $user->id,
            'status' => 'pending',
        ]);

        $jan2026Second = $this->service->generate();
        $this->assertEquals('2026-01-0002', $jan2026Second);

        // Chronological string sorting across months & years
        $this->assertTrue($dec2025 < $jan2026First);
        $this->assertTrue($jan2026First < $jan2026Second);
    }
}
