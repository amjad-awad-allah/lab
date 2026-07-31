<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCubeRequest;
use App\Http\Requests\UpdateCubeRequest;
use App\Models\Cube;
use App\Models\Test;
use App\Models\TestGroup;
use App\Services\StatisticsService;
use Illuminate\Http\Request;

class CubeController extends Controller
{
    /**
     * Display a listing of Cubes (Dashboard).
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Cube::withCount(['testGroups']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('serial_number', 'like', "%{$search}%")
                  ->orWhere('lot_number', 'like', "%{$search}%");
            });
        }

        $cubes = $query->latest()->paginate(15)->withQueryString();

        $totalCubes = Cube::count();
        $totalTestGroups = TestGroup::count();
        $totalMeasurements = Test::where(function($q) {
            $q->whereNotNull('measurement_c')->orWhereNotNull('measurement_t');
        })->count();

        foreach ($cubes as $cube) {
            $cube->total_measurements_count = Test::whereHas('testGroup', function ($q) use ($cube) {
                $q->where('cube_id', $cube->id);
            })->where(function($q) {
                $q->whereNotNull('measurement_c')->orWhereNotNull('measurement_t');
            })->count();
        }

        return view('cubes.index', compact('cubes', 'totalCubes', 'totalTestGroups', 'totalMeasurements', 'search'));
    }

    /**
     * Store a newly created Cube.
     */
    public function store(StoreCubeRequest $request)
    {
        $data = $request->validated();
        if (empty($data['color'])) {
            $data['color'] = '#3b82f6';
        }

        $cube = Cube::create($data);

        return redirect()->route('cubes.show', $cube)
            ->with('success', "Cube with Serial Number '{$cube->serial_number}' created successfully.");
    }

    /**
     * Display the specified Cube.
     */
    public function show(Cube $cube)
    {
        $cube->load([
            'testGroups' => function ($query) {
                $query->withCount([
                    'tests',
                    'tests as filled_tests_count' => function ($q) {
                        $q->whereNotNull('measurement_c')->orWhereNotNull('measurement_t');
                    }
                ])->latest();
            }
        ]);

        return view('cubes.show', compact('cube'));
    }

    /**
     * Update the specified Cube.
     */
    public function update(UpdateCubeRequest $request, Cube $cube)
    {
        $cube->update($request->validated());

        return redirect()->back()
            ->with('success', "Cube '{$cube->serial_number}' updated successfully.");
    }

    /**
     * Remove the specified Cube.
     */
    public function destroy(Cube $cube)
    {
        $serial = $cube->serial_number;
        $cube->delete();

        return redirect()->route('cubes.index')
            ->with('success', "Cube '{$serial}' and all associated test groups deleted successfully.");
    }

    /**
     * Compare multiple selected Cubes side-by-side.
     */
    public function compare(Request $request, StatisticsService $statisticsService)
    {
        $cubeIds = $request->input('cube_ids', []);

        if (empty($cubeIds)) {
            return redirect()->route('cubes.index')->with('error', 'Please select at least one Cube to compare.');
        }

        $cubes = Cube::whereIn('id', $cubeIds)->with(['testGroups.tests'])->get();

        $cubeData = [];
        foreach ($cubes as $cube) {
            $groupsStats = [];
            foreach ($cube->testGroups as $group) {
                $stats = $statisticsService->calculateForGroup($group->tests);
                $groupsStats[] = [
                    'group' => $group,
                    'stats' => $stats,
                ];
            }
            $cubeData[] = [
                'cube' => $cube,
                'groups' => $groupsStats,
            ];
        }

        return view('cubes.compare', compact('cubeData'));
    }
}
