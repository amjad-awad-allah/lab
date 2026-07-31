<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTestGroupRequest;
use App\Http\Requests\UpdateTestGroupRequest;
use App\Models\TestGroup;
use App\Services\StatisticsService;
use Illuminate\Support\Facades\DB;

class TestGroupController extends Controller
{
    /**
     * Store a newly created Test Group and automatically generate test entries.
     */
    public function store(StoreTestGroupRequest $request)
    {
        $validated = $request->validated();

        $testGroup = DB::transaction(function () use ($validated) {
            $group = TestGroup::create([
                'cube_id' => $validated['cube_id'],
                'name' => $validated['name'],
                'unit' => $validated['unit'] ?? null,
                'number_of_tests' => $validated['number_of_tests'],
            ]);

            $tests = [];
            for ($i = 1; $i <= $validated['number_of_tests']; $i++) {
                $tests[] = [
                    'test_group_id' => $group->id,
                    'test_number' => $i,
                    'measurement_c' => null,
                    'measurement_t' => null,
                    'notes' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('tests')->insert($tests);

            return $group;
        });

        return redirect()->route('test_groups.show', $testGroup)
            ->with('success', "Test Group '{$testGroup->name}' created with {$testGroup->number_of_tests} test entries.");
    }

    /**
     * Display the specified Test Group with measurements and statistical analysis.
     */
    public function show(TestGroup $testGroup, StatisticsService $statisticsService)
    {
        $testGroup->load([
            'cube',
            'tests' => function ($query) {
                $query->with('images')->orderBy('test_number', 'asc');
            }
        ]);

        $statistics = $statisticsService->calculateForGroup($testGroup->tests);

        return view('test_groups.show', compact('testGroup', 'statistics'));
    }

    /**
     * Update the specified Test Group metadata.
     */
    public function update(UpdateTestGroupRequest $request, TestGroup $testGroup)
    {
        $testGroup->update($request->validated());

        return redirect()->back()
            ->with('success', "Test Group '{$testGroup->name}' updated successfully.");
    }

    /**
     * Remove the specified Test Group.
     */
    public function destroy(TestGroup $testGroup)
    {
        $cubeId = $testGroup->cube_id;
        $name = $testGroup->name;
        $testGroup->delete();

        return redirect()->route('cubes.show', $cubeId)
            ->with('success', "Test Group '{$name}' deleted successfully.");
    }
}
