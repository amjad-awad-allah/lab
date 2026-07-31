<?php

namespace Tests\Feature;

use App\Models\Cube;
use App\Models\TestGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CubeMeasurementTest extends \Tests\TestCase
{
    use RefreshDatabase;

    public function test_can_create_and_view_cube_with_color()
    {
        $response = $this->post(route('cubes.store'), [
            'serial_number' => 'CUBE-TEST-100',
            'lot_number' => 'LOT-999',
            'color' => '#ef4444',
        ]);

        $cube = Cube::where('serial_number', 'CUBE-TEST-100')->first();
        $this->assertNotNull($cube);
        $this->assertEquals('#ef4444', $cube->color);

        $response->assertRedirect(route('cubes.show', $cube));

        $viewResponse = $this->get(route('cubes.show', $cube));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('CUBE-TEST-100');
    }

    public function test_creating_test_group_generates_n_tests()
    {
        $cube = Cube::create([
            'serial_number' => 'CUBE-TEST-200',
            'color' => '#3b82f6',
        ]);

        $response = $this->post(route('test_groups.store'), [
            'cube_id' => $cube->id,
            'name' => 'Sample A',
            'unit' => 'mg/ml',
            'number_of_tests' => 5,
        ]);

        $group = TestGroup::where('cube_id', $cube->id)->first();
        $this->assertNotNull($group);
        $this->assertEquals(5, $group->tests()->count());

        $response->assertRedirect(route('test_groups.show', $group));
    }

    public function test_can_update_test_dual_measurements()
    {
        $cube = Cube::create(['serial_number' => 'CUBE-TEST-300']);
        $group = TestGroup::create([
            'cube_id' => $cube->id,
            'name' => 'Batch 1',
            'number_of_tests' => 2,
        ]);

        $testItem = $group->tests()->create([
            'test_number' => 1,
            'measurement_c' => null,
            'measurement_t' => null,
        ]);

        $response = $this->put(route('tests.update', $testItem), [
            'measurement_c' => 1.2500,
            'measurement_t' => 0.8500,
            'notes' => 'Tested cleanly',
        ]);

        $response->assertSessionHasNoErrors();
        $testItem->refresh();
        $this->assertEquals(1.2500, $testItem->measurement_c);
        $this->assertEquals(0.8500, $testItem->measurement_t);
        $this->assertEquals(0.68, $testItem->ratio);
        $this->assertEquals('Tested cleanly', $testItem->notes);
    }
}
