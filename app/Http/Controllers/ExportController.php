<?php

namespace App\Http\Controllers;

use App\Models\Cube;
use App\Models\TestGroup;
use App\Services\StatisticsService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    /**
     * Export measurement data as Excel HTML document with embedded images and focused CV % metrics.
     */
    public function exportExcel(Request $request, StatisticsService $statisticsService)
    {
        $cubeIds = $request->input('cube_ids');

        $query = Cube::with(['testGroups.tests.images']);

        if (!empty($cubeIds)) {
            if (is_string($cubeIds)) {
                $cubeIds = explode(',', $cubeIds);
            }
            $query->whereIn('id', $cubeIds);
        }

        $cubes = $query->get();

        $cubesData = [];
        foreach ($cubes as $cube) {
            $groupsData = [];
            foreach ($cube->testGroups as $group) {
                $stats = $statisticsService->calculateForGroup($group->tests);
                $groupsData[] = [
                    'group' => $group,
                    'statistics' => $stats,
                ];
            }
            $cubesData[] = [
                'cube' => $cube,
                'groupsData' => $groupsData,
            ];
        }

        $format = $request->input('format', 'xls');
        $extension = ($format === 'html') ? 'html' : 'xls';

        $filename = "cube_measurements_with_images_" . date('Y-m-d_H-i') . "." . $extension;
        $html = view('exports.excel_with_images', compact('cubesData'))->render();

        $contentType = ($extension === 'html')
            ? 'text/html; charset=utf-8'
            : 'application/vnd.ms-excel; charset=utf-8';

        return response($html, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Export measurement data as a standard CSV spreadsheet focusing on CV % metrics.
     */
    public function exportCsv(Request $request, StatisticsService $statisticsService)
    {
        $cubeIds = $request->input('cube_ids');

        $query = Cube::with(['testGroups.tests']);

        if (!empty($cubeIds)) {
            if (is_string($cubeIds)) {
                $cubeIds = explode(',', $cubeIds);
            }
            $query->whereIn('id', $cubeIds);
        }

        $cubes = $query->get();

        $filename = "cube_measurements_export_" . date('Y-m-d_H-i') . ".csv";

        $headers = [
            "Content-Type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($cubes, $statisticsService) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Section 1: Raw Measurements Table (Without Lot Number, 2 decimals)
            fputcsv($file, ['--- RAW TEST MEASUREMENTS ---']);
            fputcsv($file, [
                'Cube Serial',
                'Cube Color',
                'Test Group',
                'Unit',
                'Test #',
                'Measurement C',
                'Measurement T',
                'T/C Ratio',
                'Notes',
                'Date Recorded'
            ]);

            foreach ($cubes as $cube) {
                foreach ($cube->testGroups as $group) {
                    foreach ($group->tests as $test) {
                        fputcsv($file, [
                            $cube->serial_number,
                            $cube->color ?? '#3b82f6',
                            $group->name,
                            $group->unit ?? '',
                            $test->test_number,
                            $test->measurement_c !== null ? number_format($test->measurement_c, 2) : '',
                            $test->measurement_t !== null ? number_format($test->measurement_t, 2) : '',
                            $test->ratio !== null ? number_format($test->ratio, 2) : '',
                            $test->notes ?? '',
                            $test->updated_at ? $test->updated_at->format('Y-m-d H:i') : ''
                        ]);
                    }
                }
            }

            fputcsv($file, []);
            fputcsv($file, ['--- CV % PRECISION SUMMARY ---']);

            foreach ($cubes as $cube) {
                foreach ($cube->testGroups as $group) {
                    $stats = $statisticsService->calculateForGroup($group->tests);

                    fputcsv($file, ["Cube: {$cube->serial_number}", "Group: {$group->name}", "Unit: " . ($group->unit ?? 'N/A')]);
                    fputcsv($file, ['Channel', 'Coefficient of Variation (CV %)', 'Mean (x̄)', 'Count (N)']);
                    fputcsv($file, ['Line C', $stats['c']['cv'] . '%', number_format($stats['c']['mean'], 2), $stats['c']['count']]);
                    fputcsv($file, ['Line T', $stats['t']['cv'] . '%', number_format($stats['t']['mean'], 2), $stats['t']['count']]);
                    fputcsv($file, ['T / C Ratio', $stats['ratio']['cv'] . '%', number_format($stats['ratio']['mean'], 2), $stats['ratio']['count']]);
                    fputcsv($file, []);
                }
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Display printable PDF report view for a Test Group.
     */
    public function exportPdfGroup(TestGroup $testGroup, StatisticsService $statisticsService)
    {
        $testGroup->load(['cube', 'tests.images']);
        $statistics = $statisticsService->calculateForGroup($testGroup->tests);

        return view('exports.pdf_report', [
            'type' => 'group',
            'testGroup' => $testGroup,
            'cube' => $testGroup->cube,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Display printable PDF report view for an entire Cube.
     */
    public function exportPdfCube(Cube $cube, StatisticsService $statisticsService)
    {
        $cube->load(['testGroups.tests.images']);

        $groupsData = [];
        foreach ($cube->testGroups as $group) {
            $stats = $statisticsService->calculateForGroup($group->tests);
            $groupsData[] = [
                'group' => $group,
                'statistics' => $stats,
            ];
        }

        return view('exports.pdf_report', [
            'type' => 'cube',
            'cube' => $cube,
            'groupsData' => $groupsData,
        ]);
    }
}
