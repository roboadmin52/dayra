<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\BillingService;
use Carbon\Carbon;

class BillingTest extends TestCase
{
    protected $billingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->billingService = new BillingService();
    }

    public function test_minimum_60_minutes()
    {
        $this->assertEquals(60, $this->billingService->calculateBillableMinutes(30));
        $this->assertEquals(60, $this->billingService->calculateBillableMinutes(45));
        $this->assertEquals(60, $this->billingService->calculateBillableMinutes(60));
    }

    public function test_grace_period_rounding()
    {
        // 70 -> 60
        $this->assertEquals(60, $this->billingService->calculateBillableMinutes(70));
        // 75 -> 60
        $this->assertEquals(60, $this->billingService->calculateBillableMinutes(75));
        // 76 -> 120
        $this->assertEquals(120, $this->billingService->calculateBillableMinutes(76));
    }

    public function test_rounding_examples()
    {
        $this->assertEquals(120, $this->billingService->calculateBillableMinutes(120));
        $this->assertEquals(120, $this->billingService->calculateBillableMinutes(135));
        $this->assertEquals(180, $this->billingService->calculateBillableMinutes(136));
    }
}
