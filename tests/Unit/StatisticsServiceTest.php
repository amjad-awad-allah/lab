<?php

namespace Tests\Unit;

use App\Services\StatisticsService;
use PHPUnit\Framework\TestCase;

class StatisticsServiceTest extends TestCase
{
    private StatisticsService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new StatisticsService();
    }

    public function test_handles_empty_values()
    {
        $stats = $this->service->calculateSingle([]);
        $this->assertEquals(0, $stats['count']);
        $this->assertEquals(0.0, $stats['mean']);
        $this->assertEquals(0.0, $stats['median']);
        $this->assertEquals(0.0, $stats['sd']);
        $this->assertEquals(0.0, $stats['cv']);
    }

    public function test_handles_single_value()
    {
        $stats = $this->service->calculateSingle([10.5]);
        $this->assertEquals(1, $stats['count']);
        $this->assertEquals(10.5, $stats['mean']);
        $this->assertEquals(10.5, $stats['median']);
        $this->assertEquals(0.0, $stats['sd']);
        $this->assertEquals(0.0, $stats['cv']);
    }

    public function test_calculates_correct_statistics()
    {
        // Sample: 10, 20, 30, 40, 50
        // N = 5
        // Mean = 30.0000
        // Variance = 250.0000
        // SD = 15.8114
        // SE = 7.0711
        // CV = (15.8114 / 30.0000) * 100 = 52.70%
        $stats = $this->service->calculateSingle([10, 20, 30, 40, 50]);

        $this->assertEquals(5, $stats['count']);
        $this->assertEquals(30.0, $stats['mean']);
        $this->assertEquals(30.0, $stats['median']);
        $this->assertEquals(10.0, $stats['min']);
        $this->assertEquals(50.0, $stats['max']);
        $this->assertEquals(250.0, $stats['variance']);
        $this->assertEquals(15.8114, $stats['sd']);
        $this->assertEquals(7.0711, $stats['se']);
        $this->assertEquals(52.70, $stats['cv']);
    }

    public function test_lab_sample_measurements_cv_calculation()
    {
        // Sample lab measurements: 1.25, 1.28, 1.24, 1.26, 1.27
        // N = 5
        // Mean = 1.2600
        // SD = 0.0158
        // CV = (0.0158 / 1.2600) * 100 = 1.25%
        $stats = $this->service->calculateSingle([1.25, 1.28, 1.24, 1.26, 1.27]);

        $this->assertEquals(5, $stats['count']);
        $this->assertEquals(1.26, $stats['mean']);
        $this->assertEquals(0.0158, $stats['sd']);
        $this->assertEquals(1.25, $stats['cv']);
    }

    public function test_handles_zero_mean_without_division_by_zero()
    {
        $stats = $this->service->calculateSingle([-5, 5]);
        $this->assertEquals(2, $stats['count']);
        $this->assertEquals(0.0, $stats['mean']);
        $this->assertEquals(0.0, $stats['cv']);
    }
}
