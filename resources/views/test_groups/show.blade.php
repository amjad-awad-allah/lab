@extends('layouts.app')

@section('title', 'Test Group ' . $testGroup->name)

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('cubes.index') }}" class="text-decoration-none"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cubes.show', $testGroup->cube_id) }}" class="text-decoration-none">Cube {{ $testGroup->cube->serial_number }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $testGroup->name }}</li>
        </ol>
    </nav>

    <!-- Test Group Header Card -->
    <div class="card card-custom p-4 mb-4" style="border-left: 5px solid {{ $testGroup->cube->color ?? '#3b82f6' }};">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="rounded-circle d-inline-block border shadow-sm" style="width: 18px; height: 18px; background-color: {{ $testGroup->cube->color ?? '#3b82f6' }};"></span>
                    <h1 class="h3 fw-bold mb-0">Test Group: {{ $testGroup->name }}</h1>
                    @if ($testGroup->unit)
                        <span class="badge badge-unit fs-6"><i class="bi bi-ruler me-1"></i>{{ $testGroup->unit }}</span>
                    @endif
                </div>
                <div class="text-muted small">
                    <span><i class="bi bi-box-seam me-1"></i><strong>Cube Serial:</strong> {{ $testGroup->cube->serial_number }}</span> &bull;
                    <span><i class="bi bi-check2-square me-1"></i><strong>Target Tests:</strong> {{ $testGroup->number_of_tests }}</span> &bull;
                    <span><i class="bi bi-calendar3 me-1"></i><strong>Created:</strong> {{ $testGroup->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('export.excel') }}?cube_ids={{ $testGroup->cube_id }}" class="btn btn-success fw-semibold shadow-sm">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel (with Images)
                </a>
                <a href="{{ route('export.pdf.group', $testGroup) }}" target="_blank" class="btn btn-outline-danger fw-semibold">
                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF Report
                </a>
                <a href="{{ route('export.csv') }}?cube_ids={{ $testGroup->cube_id }}" class="btn btn-outline-success fw-semibold">
                    <i class="bi bi-file-earmark-text me-1"></i> Export CSV
                </a>
                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editGroupModal">
                    <i class="bi bi-pencil me-1"></i> Edit Group
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Section with Channel Tabs -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-calculator-fill text-primary me-2"></i>Statistical Analysis (C & T Lines)</h4>
        <span class="badge bg-light text-dark border"><i class="bi bi-info-circle me-1"></i>Auto-computed from {{ $statistics['count'] }} recorded value(s)</span>
    </div>

    <!-- Nav Tabs for Channels -->
    <ul class="nav nav-pills mb-3 gap-2" id="statsTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold" id="channel-ratio-tab" data-bs-toggle="tab" data-bs-target="#channel-ratio" type="button" role="tab">
                <i class="bi bi-percent me-1"></i> T / C Ratio Stats
                <i class="bi bi-info-circle ms-1 text-secondary" data-bs-toggle="tooltip" title="Normalized ratio of Test Line signal divided by Control Line signal (T/C)."></i>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="channel-c-tab" data-bs-toggle="tab" data-bs-target="#channel-c" type="button" role="tab">
                <i class="bi bi-1-circle me-1"></i> Line C  Stats
                <i class="bi bi-info-circle ms-1 text-secondary" data-bs-toggle="tooltip" title="Control Line (C): Reference baseline signal measurements."></i>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="channel-t-tab" data-bs-toggle="tab" data-bs-target="#channel-t" type="button" role="tab">
                <i class="bi bi-2-circle me-1"></i> Line T Stats
                <i class="bi bi-info-circle ms-1 text-secondary" data-bs-toggle="tooltip" title="Test Line (T): Target analyte signal measurements."></i>
            </button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content mb-4" id="statsTabContent">
        <!-- T/C Ratio Stats -->
        <div class="tab-pane fade show active" id="channel-ratio" role="tabpanel">
            <div class="row g-3 align-items-stretch">
                <!-- Highlighted Main Hero Card for CV % -->
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="card p-3 h-100 shadow-sm border-0 bg-white" style="border-left: 6px solid #ec4899 !important; background: linear-gradient(135deg, #ffffff 0%, #fdf2f8 100%);" data-bs-toggle="tooltip" data-bs-placement="top" title="Coefficient of Variation (CV%): Relative standard deviation expressed as a percentage. Lower values indicate higher measurement precision and repeatability.">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-uppercase text-secondary small">Key Metric: T/C Ratio CV %</span>
                            <i class="bi bi-info-circle text-muted"></i>
                        </div>
                        <div class="display-5 fw-bold my-1" style="color: #be185d;">
                            {{ $statistics['ratio']['count'] > 1 && $statistics['ratio']['mean'] != 0 ? number_format($statistics['ratio']['cv'], 2) . '%' : 'N/A' }}
                        </div>
                        <div class="mt-2">
                            @if ($statistics['ratio']['count'] > 1 && $statistics['ratio']['mean'] != 0)
                                @php $cvVal = $statistics['ratio']['cv']; @endphp
                                @if ($cvVal <= 5.0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill"><i class="bi bi-shield-check me-1"></i>Excellent Precision (CV ≤ 5%)</span>
                                @elseif ($cvVal <= 10.0)
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill"><i class="bi bi-exclamation-circle me-1"></i>Acceptable Precision (5% - 10%)</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill"><i class="bi bi-exclamation-triangle me-1"></i>High Variability (CV > 10%)</span>
                                @endif
                            @else
                                <span class="text-muted small fst-italic">Requires at least 2 recorded measurements</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Secondary Summary Stats -->
                <div class="col-12 col-md-7 col-lg-8">
                    <div class="row g-2 h-100">
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #10b981;" data-bs-toggle="tooltip" title="Arithmetic average of T/C ratios.">
                                <div class="stat-label">Mean Ratio (x̄) <i class="bi bi-info-circle text-muted"></i></div>
                                <div class="stat-value text-success">
                                    {{ $statistics['ratio']['count'] > 0 ? number_format($statistics['ratio']['mean'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #3b82f6;" data-bs-toggle="tooltip" title="Total number of valid ratio measurements.">
                                <div class="stat-label">Count (N) <i class="bi bi-info-circle text-muted"></i></div>
                                <div class="stat-value text-primary">{{ $statistics['ratio']['count'] }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #f59e0b;" data-bs-toggle="tooltip" title="Sample Standard Deviation (N-1).">
                                <div class="stat-label">Std Dev (SD) <i class="bi bi-info-circle text-muted"></i></div>
                                <div class="stat-value text-warning">
                                    {{ $statistics['ratio']['count'] > 1 ? number_format($statistics['ratio']['sd'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #06b6d4;" data-bs-toggle="tooltip" title="Middle value of sorted ratios.">
                                <div class="stat-label">Median <i class="bi bi-info-circle text-muted"></i></div>
                                <div class="stat-value text-info">
                                    {{ $statistics['ratio']['count'] > 0 ? number_format($statistics['ratio']['median'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #8b5cf6;" data-bs-toggle="tooltip" title="Standard Error of the Mean: SD / sqrt(N).">
                                <div class="stat-label">Std Error (SE) <i class="bi bi-info-circle text-muted"></i></div>
                                <div class="stat-value" style="color: #8b5cf6;">
                                    {{ $statistics['ratio']['count'] > 1 ? number_format($statistics['ratio']['se'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #64748b;" data-bs-toggle="tooltip" title="Lowest and Highest T/C ratio range.">
                                <div class="stat-label">Min / Max Range <i class="bi bi-info-circle text-muted"></i></div>
                                <div class="stat-value fs-6 fw-bold text-dark pt-1">
                                    {{ $statistics['ratio']['count'] > 0 ? number_format($statistics['ratio']['min'], 3) . ' - ' . number_format($statistics['ratio']['max'], 3) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Line C Stats -->
        <div class="tab-pane fade" id="channel-c" role="tabpanel">
            <div class="row g-3 align-items-stretch">
                <!-- Highlighted Hero Card for Line C CV % -->
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="card p-3 h-100 shadow-sm border-0 bg-white" style="border-left: 6px solid #3b82f6 !important; background: linear-gradient(135deg, #ffffff 0%, #eff6ff 100%);" data-bs-toggle="tooltip" data-bs-placement="top" title="Line C Coefficient of Variation (CV%): Relative variation of Control signal.">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-uppercase text-secondary small">Key Metric: Line C CV %</span>
                            <i class="bi bi-info-circle text-muted"></i>
                        </div>
                        <div class="display-5 fw-bold my-1 text-primary">
                            {{ $statistics['c']['count'] > 1 && $statistics['c']['mean'] != 0 ? number_format($statistics['c']['cv'], 2) . '%' : 'N/A' }}
                        </div>
                        <div class="mt-2">
                            @if ($statistics['c']['count'] > 1 && $statistics['c']['mean'] != 0)
                                @php $cvC = $statistics['c']['cv']; @endphp
                                @if ($cvC <= 5.0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill"><i class="bi bi-shield-check me-1"></i>Excellent Control (CV ≤ 5%)</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill"><i class="bi bi-exclamation-circle me-1"></i>Control Variation (CV: {{ number_format($cvC, 1) }}%)</span>
                                @endif
                            @else
                                <span class="text-muted small fst-italic">Requires at least 2 recorded measurements</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Secondary Summary Stats -->
                <div class="col-12 col-md-7 col-lg-8">
                    <div class="row g-2 h-100">
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #3b82f6;">
                                <div class="stat-label">Mean C (x̄)</div>
                                <div class="stat-value text-primary">
                                    {{ $statistics['c']['count'] > 0 ? number_format($statistics['c']['mean'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #3b82f6;">
                                <div class="stat-label">Count (N)</div>
                                <div class="stat-value text-primary">{{ $statistics['c']['count'] }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #f59e0b;">
                                <div class="stat-label">Std Dev (SD)</div>
                                <div class="stat-value text-warning">
                                    {{ $statistics['c']['count'] > 1 ? number_format($statistics['c']['sd'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #06b6d4;">
                                <div class="stat-label">Median C</div>
                                <div class="stat-value text-info">
                                    {{ $statistics['c']['count'] > 0 ? number_format($statistics['c']['median'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #8b5cf6;">
                                <div class="stat-label">Std Error (SE)</div>
                                <div class="stat-value" style="color: #8b5cf6;">
                                    {{ $statistics['c']['count'] > 1 ? number_format($statistics['c']['se'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #64748b;">
                                <div class="stat-label">Min / Max Range</div>
                                <div class="stat-value fs-6 fw-bold text-dark pt-1">
                                    {{ $statistics['c']['count'] > 0 ? number_format($statistics['c']['min'], 3) . ' - ' . number_format($statistics['c']['max'], 3) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Line T Stats -->
        <div class="tab-pane fade" id="channel-t" role="tabpanel">
            <div class="row g-3 align-items-stretch">
                <!-- Highlighted Hero Card for Line T CV % -->
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="card p-3 h-100 shadow-sm border-0 bg-white" style="border-left: 6px solid #8b5cf6 !important; background: linear-gradient(135deg, #ffffff 0%, #f3e8ff 100%);" data-bs-toggle="tooltip" data-bs-placement="top" title="Line T Coefficient of Variation (CV%): Relative variation of Test signal.">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-uppercase text-secondary small">Key Metric: Line T CV %</span>
                            <i class="bi bi-info-circle text-muted"></i>
                        </div>
                        <div class="display-5 fw-bold my-1" style="color: #7c3aed;">
                            {{ $statistics['t']['count'] > 1 && $statistics['t']['mean'] != 0 ? number_format($statistics['t']['cv'], 2) . '%' : 'N/A' }}
                        </div>
                        <div class="mt-2">
                            @if ($statistics['t']['count'] > 1 && $statistics['t']['mean'] != 0)
                                @php $cvT = $statistics['t']['cv']; @endphp
                                @if ($cvT <= 5.0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill"><i class="bi bi-shield-check me-1"></i>Excellent Signal (CV ≤ 5%)</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill"><i class="bi bi-exclamation-circle me-1"></i>Signal Variation (CV: {{ number_format($cvT, 1) }}%)</span>
                                @endif
                            @else
                                <span class="text-muted small fst-italic">Requires at least 2 recorded measurements</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Secondary Summary Stats -->
                <div class="col-12 col-md-7 col-lg-8">
                    <div class="row g-2 h-100">
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #8b5cf6;">
                                <div class="stat-label">Mean T (x̄)</div>
                                <div class="stat-value" style="color: #8b5cf6;">
                                    {{ $statistics['t']['count'] > 0 ? number_format($statistics['t']['mean'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #8b5cf6;">
                                <div class="stat-label">Count (N)</div>
                                <div class="stat-value" style="color: #8b5cf6;">{{ $statistics['t']['count'] }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #f59e0b;">
                                <div class="stat-label">Std Dev (SD)</div>
                                <div class="stat-value text-warning">
                                    {{ $statistics['t']['count'] > 1 ? number_format($statistics['t']['sd'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #06b6d4;">
                                <div class="stat-label">Median T</div>
                                <div class="stat-value text-info">
                                    {{ $statistics['t']['count'] > 0 ? number_format($statistics['t']['median'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #8b5cf6;">
                                <div class="stat-label">Std Error (SE)</div>
                                <div class="stat-value" style="color: #8b5cf6;">
                                    {{ $statistics['t']['count'] > 1 ? number_format($statistics['t']['se'], 4) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="stat-card p-3 h-100" style="border-left-color: #64748b;">
                                <div class="stat-label">Min / Max Range</div>
                                <div class="stat-value fs-6 fw-bold text-dark pt-1">
                                    {{ $statistics['t']['count'] > 0 ? number_format($statistics['t']['min'], 3) . ' - ' . number_format($statistics['t']['max'], 3) : 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card card-custom p-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0" data-bs-toggle="tooltip" title="Interactive graph plotting Line C  vs Line T  values. Hover over data points to see exact measurements and percentage deviation.">
                <i class="bi bi-graph-up text-primary me-2"></i>Line C & Line T Dual Trend Chart <i class="bi bi-info-circle text-muted fs-6"></i>
            </h5>
            <small class="text-muted">Hover data points for detailed signal values</small>
        </div>
        <div style="height: 250px; position: relative;">
            <canvas id="measurementsChart"></canvas>
        </div>
    </div>

    <!-- Tests List Table -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-list-check text-primary me-2"></i>Test Entries ({{ $testGroup->tests->count() }})</h4>
    </div>

    <div class="card card-custom overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-custom table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">Test #</th>
                        <th data-bs-toggle="tooltip" title="Control Line Measurement Value (Reference signal)">Measurement C<i class="bi bi-info-circle text-muted"></i></th>
                        <th data-bs-toggle="tooltip" title="Test Line Measurement Value (Analyte signal)">Measurement T <i class="bi bi-info-circle text-muted"></i></th>
                        <th data-bs-toggle="tooltip" title="Ratio of Test Line signal divided by Control Line signal (T / C)">T / C Ratio <i class="bi bi-info-circle text-muted"></i></th>
                        <th>Status</th>
                        <th>Attached Photos</th>
                        <th>Notes</th>
                        <th class="text-end" style="width: 130px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($testGroup->tests as $test)
                        <tr>
                            <td class="fw-bold text-center bg-light">#{{ $test->test_number }}</td>
                            <td>
                                @if ($test->measurement_c !== null)
                                    <span class="fw-bold text-primary">{{ number_format($test->measurement_c, 4) }}</span>
                                @else
                                    <span class="text-muted fst-italic">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if ($test->measurement_t !== null)
                                    <span class="fw-bold text-purple" style="color: #8b5cf6;">{{ number_format($test->measurement_t, 4) }}</span>
                                @else
                                    <span class="text-muted fst-italic">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if ($test->ratio !== null)
                                    <span class="badge bg-success bg-opacity-10 text-success fs-6 fw-bold">{{ number_format($test->ratio, 4) }}</span>
                                @else
                                    <span class="text-muted small">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if ($test->measurement_c !== null || $test->measurement_t !== null)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">
                                        <i class="bi bi-check-circle me-1"></i> Recorded
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1">
                                        <i class="bi bi-dash-circle me-1"></i> Pending
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if ($test->images->count() > 0)
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        @foreach ($test->images as $img)
                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="thumbnail-img" alt="Test Image" data-bs-toggle="modal" data-bs-target="#viewImageModal{{ $img->id }}">

                                            <!-- Image Viewer Modal -->
                                            <div class="modal fade" id="viewImageModal{{ $img->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                                    <div class="modal-content text-start">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title fw-bold"><i class="bi bi-image me-2"></i>Test #{{ $test->test_number }} Photo</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body text-center p-0 bg-dark position-relative">
                                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="img-fluid" style="max-height: 75vh;" alt="Full Resolution">
                                                        </div>
                                                        <div class="modal-footer justify-content-between">
                                                            <span class="text-muted small"><i class="bi bi-clock me-1"></i>Uploaded: {{ $img->created_at ? \Carbon\Carbon::parse($img->created_at)->format('Y-m-d H:i') : 'N/A' }}</span>
                                                            <form action="{{ route('test_images.destroy', $img) }}" method="POST" onsubmit="return confirm('Remove this photo?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i> Remove Photo</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">No photos</span>
                                @endif
                            </td>
                            <td>
                                <span class="small text-secondary">{{ $test->notes ? Str::limit($test->notes, 35) : '-' }}</span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#editTestModal{{ $test->id }}">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>

                                <!-- Edit Test Data Modal -->
                                <div class="modal fade" id="editTestModal{{ $test->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content text-start">
                                            <form action="{{ route('tests.update', $test) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold"><i class="bi bi-calculator text-primary me-2"></i>Enter Test #{{ $test->test_number }} Dual Measurements</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col-6">
                                                            <label class="form-label fw-semibold">Measurement C <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.0001" name="measurement_c" class="form-control form-control-lg fw-bold text-primary" placeholder="e.g. 1.2500" value="{{ old('measurement_c', $test->measurement_c) }}" required>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label fw-semibold">Measurement T  <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.0001" name="measurement_t" class="form-control form-control-lg fw-bold" style="color: #8b5cf6;" placeholder="e.g. 0.8500" value="{{ old('measurement_t', $test->measurement_t) }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Attach Photos (Optional)</label>
                                                        <input type="file" name="images[]" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp" multiple>
                                                        <div class="form-text">Select one or more photos (JPG, PNG, WEBP, max 5MB).</div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Notes (Optional)</label>
                                                        <textarea name="notes" class="form-control" rows="3" placeholder="Observation notes...">{{ old('notes', $test->notes) }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-save me-1"></i> Save Data</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Group Modal -->
    <div class="modal fade" id="editGroupModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-start">
                <form action="{{ route('test_groups.update', $testGroup) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Test Group</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Group Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $testGroup->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Unit of Measurement (Optional)</label>
                            <input type="text" name="unit" class="form-control" placeholder="e.g. mg/ml, nm, %, seconds" value="{{ old('unit', $testGroup->unit) }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('measurementsChart').getContext('2d');

        const labels = [
            @foreach ($testGroup->tests as $test)
                "Test #{{ $test->test_number }}",
            @endforeach
        ];

        const cData = [
            @foreach ($testGroup->tests as $test)
                {{ $test->measurement_c !== null ? $test->measurement_c : 'null' }},
            @endforeach
        ];

        const tData = [
            @foreach ($testGroup->tests as $test)
                {{ $test->measurement_t !== null ? $test->measurement_t : 'null' }},
            @endforeach
        ];

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Line C (Control)',
                        data: cData,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        pointBackgroundColor: '#1d4ed8',
                        pointRadius: 5,
                        fill: false,
                        tension: 0.2
                    },
                    {
                        label: 'Line T',
                        data: tData,
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 2,
                        pointBackgroundColor: '#6d28d9',
                        pointRadius: 5,
                        fill: false,
                        tension: 0.2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) label += ': ';
                                if (context.parsed.y !== null) {
                                    label += context.parsed.y;
                                    @if ($testGroup->unit)
                                        label += ' {{ $testGroup->unit }}';
                                    @endif
                                }
                                return label;
                            },
                            afterBody: function(context) {
                                if (!context || !context.length) return '';
                                let index = context[0].dataIndex;
                                let c = cData[index];
                                let t = tData[index];
                                if (c !== null && t !== null && c > 0) {
                                    let ratio = (t / c).toFixed(4);
                                    return '\nCalculated T/C Ratio: ' + ratio + ' (Test signal normalized by Control signal)';
                                }
                                return '';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
