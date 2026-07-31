<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratory Measurement & CV % Report</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            font-size: 12px;
        }

        .report-header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .table-stat th {
            background-color: #0f172a !important;
            color: #ffffff !important;
            font-size: 11px;
        }

        .table-stat td {
            font-size: 12px;
        }

        .bg-highlight {
            background-color: #fdf2f8 !important;
            color: #be185d !important;
            font-weight: bold;
        }

        .color-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            color: #ffffff;
            font-weight: bold;
            font-size: 11px;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body class="p-4">

    <!-- Action Bar (hidden on print) -->
    <div class="no-print d-flex justify-content-between align-items-center mb-4 bg-light p-3 rounded-3 border">
        <div>
            <h5 class="fw-bold mb-0">Laboratory Measurement PDF Report</h5>
            <small class="text-muted">Use your browser's Print dialog to Save as PDF or Print directly.</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print();" class="btn btn-primary fw-bold">
                <i class="bi bi-printer me-1"></i> Print / Save as PDF
            </button>
            <button onclick="window.close();" class="btn btn-outline-secondary">Close Window</button>
        </div>
    </div>

    <!-- Document Header -->
    <div class="report-header d-flex justify-content-between align-items-end">
        <div>
            <h2 class="fw-bold mb-1">Laboratory Measurement Report</h2>
            <div class="text-muted">Cube Devices Measurement & CV % Precision Log</div>
        </div>
        <div class="text-end text-muted small">
            <div><strong>Report Date:</strong> {{ date('Y-m-d H:i') }}</div>
            <div><strong>System:</strong> Cube Lab Analytics</div>
        </div>
    </div>

    @if ($type === 'group')
        <!-- Single Group Report Header -->
        <div class="card mb-4 border-0 bg-light p-3">
            <div class="row align-items-center">
                <div class="col-6">
                    <div><strong>Cube Serial Number:</strong> {{ $cube->serial_number }}</div>
                    <div>
                        <strong>Cube Color:</strong> 
                        <span class="color-badge" style="background-color: {{ $cube->color ?? '#3b82f6' }};">
                            {{ $cube->color ?? '#3b82f6' }}
                        </span>
                    </div>
                </div>
                <div class="col-6 text-end">
                    <div><strong>Test Group:</strong> {{ $testGroup->name }}</div>
                    <div><strong>Unit of Measurement:</strong> {{ $testGroup->unit ?? 'N/A' }}</div>
                    <div><strong>Target Tests:</strong> {{ $testGroup->number_of_tests }}</div>
                </div>
            </div>
        </div>

        <!-- Focused CV % Summary Table -->
        <h5 class="fw-bold mb-2">CV % Precision Summary</h5>
        <table class="table table-bordered table-sm table-stat align-middle mb-4">
            <thead>
                <tr>
                    <th>Channel</th>
                    <th>Coefficient of Variation (CV %)</th>
                    <th>Mean (x̄)</th>
                    <th>Count (N)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="table-primary">
                    <td class="fw-bold">Line C</td>
                    <td class="fw-bold text-primary fs-6">{{ number_format($statistics['c']['cv'], 2) }}%</td>
                    <td>{{ number_format($statistics['c']['mean'], 2) }}</td>
                    <td>{{ $statistics['c']['count'] }}</td>
                </tr>
                <tr style="background-color: #f3e8ff;">
                    <td class="fw-bold">Line T</td>
                    <td class="fw-bold fs-6" style="color: #6d28d9;">{{ number_format($statistics['t']['cv'], 2) }}%</td>
                    <td>{{ number_format($statistics['t']['mean'], 2) }}</td>
                    <td>{{ $statistics['t']['count'] }}</td>
                </tr>
                <tr class="bg-highlight">
                    <td class="fw-bold">T / C Ratio</td>
                    <td class="fw-bold fs-6">{{ number_format($statistics['ratio']['cv'], 2) }}%</td>
                    <td><strong>{{ number_format($statistics['ratio']['mean'], 2) }}</strong></td>
                    <td>{{ $statistics['ratio']['count'] }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Detailed Measurements Table -->
        <h5 class="fw-bold mb-2">Measurement Entries</h5>
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">Test #</th>
                    <th>Measurement C</th>
                    <th>Measurement T</th>
                    <th>T / C Ratio</th>
                    <th>Notes</th>
                    <th>Date Recorded</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($testGroup->tests as $t)
                    <tr>
                        <td class="fw-bold">#{{ $t->test_number }}</td>
                        <td>{{ $t->measurement_c !== null ? number_format($t->measurement_c, 2) : '-' }}</td>
                        <td>{{ $t->measurement_t !== null ? number_format($t->measurement_t, 2) : '-' }}</td>
                        <td class="fw-bold">{{ $t->ratio !== null ? number_format($t->ratio, 2) : '-' }}</td>
                        <td>{{ $t->notes ?? '-' }}</td>
                        <td>{{ $t->updated_at ? $t->updated_at->format('Y-m-d H:i') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <!-- Full Cube Report -->
        <div class="card mb-4 border-0 bg-light p-3">
            <div class="row align-items-center">
                <div class="col-6">
                    <div><strong>Cube Serial Number:</strong> {{ $cube->serial_number }}</div>
                    <div>
                        <strong>Cube Color:</strong> 
                        <span class="color-badge" style="background-color: {{ $cube->color ?? '#3b82f6' }};">
                            {{ $cube->color ?? '#3b82f6' }}
                        </span>
                    </div>
                </div>
                <div class="col-6 text-end">
                    <div><strong>Total Test Groups:</strong> {{ count($groupsData) }}</div>
                    <div><strong>Registration Date:</strong> {{ $cube->created_at->format('Y-m-d H:i') }}</div>
                </div>
            </div>
        </div>

        @foreach ($groupsData as $gData)
            @php
                $group = $gData['group'];
                $stats = $gData['statistics'];
            @endphp
            <div class="mb-4">
                <h5 class="fw-bold border-bottom pb-1 text-primary">Group: {{ $group->name }} {{ $group->unit ? "({$group->unit})" : '' }}</h5>
                
                <!-- Focused Group CV % Table -->
                <table class="table table-bordered table-sm table-stat align-middle mb-3">
                    <thead>
                        <tr>
                            <th>Channel</th>
                            <th>Coefficient of Variation (CV %)</th>
                            <th>Mean (x̄)</th>
                            <th>Count (N)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">Line C</td>
                            <td class="fw-bold text-primary fs-6">{{ number_format($stats['c']['cv'], 2) }}%</td>
                            <td>{{ number_format($stats['c']['mean'], 2) }}</td>
                            <td>{{ $stats['c']['count'] }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Line T</td>
                            <td class="fw-bold fs-6" style="color: #6d28d9;">{{ number_format($stats['t']['cv'], 2) }}%</td>
                            <td>{{ number_format($stats['t']['mean'], 2) }}</td>
                            <td>{{ $stats['t']['count'] }}</td>
                        </tr>
                        <tr class="bg-highlight">
                            <td class="fw-bold">T / C Ratio</td>
                            <td class="fw-bold fs-6">{{ number_format($stats['ratio']['cv'], 2) }}%</td>
                            <td><strong>{{ number_format($stats['ratio']['mean'], 2) }}</strong></td>
                            <td>{{ $stats['ratio']['count'] }}</td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-sm table-bordered align-middle mb-4">
                    <thead class="table-light">
                        <tr>
                            <th>Test #</th>
                            <th>Measurement C</th>
                            <th>Measurement T</th>
                            <th>T / C Ratio</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($group->tests as $t)
                            <tr>
                                <td>#{{ $t->test_number }}</td>
                                <td>{{ $t->measurement_c !== null ? number_format($t->measurement_c, 2) : '-' }}</td>
                                <td>{{ $t->measurement_t !== null ? number_format($t->measurement_t, 2) : '-' }}</td>
                                <td class="fw-bold">{{ $t->ratio !== null ? number_format($t->ratio, 2) : '-' }}</td>
                                <td>{{ $t->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif

</body>
</html>