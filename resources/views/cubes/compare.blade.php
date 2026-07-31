@extends('layouts.app')

@section('title', 'Multi-Cube Comparison')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('cubes.index') }}" class="text-decoration-none"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Multi-Cube Comparison</li>
        </ol>
    </nav>

    <!-- Header Card -->
    <div class="card card-custom p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1"><i class="bi bi-diagram-3 text-primary me-2"></i>Multi-Cube Comparison View</h1>
                <p class="text-muted mb-0">Comparing key precision metrics (CV%) and mean signals across {{ count($cubeData) }} selected Cube devices.</p>
            </div>
            <div>
                @php
                    $cIds = collect($cubeData)->pluck('cube.id')->implode(',');
                @endphp
                <a href="{{ route('export.csv') }}?cube_ids={{ $cIds }}" class="btn btn-outline-success fw-semibold">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Selected to CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Comparison Cards Grid -->
    <div class="row g-4 mb-4">
        @foreach ($cubeData as $item)
            @php
                $cube = $item['cube'];
                $groups = $item['groups'];
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4" style="border-top: 6px solid {{ $cube->color ?? '#3b82f6' }};">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="rounded-circle d-inline-block border shadow-sm" style="width: 20px; height: 20px; background-color: {{ $cube->color ?? '#3b82f6' }};"></span>
                        <h4 class="fw-bold mb-0">{{ $cube->serial_number }}</h4>
                    </div>

                    <p class="text-muted small mb-3">
                        <i class="bi bi-tag me-1"></i>Lot Number: <strong>{{ $cube->lot_number ?? 'N/A' }}</strong>
                    </p>

                    <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-folder-check me-1"></i>Test Groups Precision (CV %)</h6>

                    @forelse ($groups as $gData)
                        @php
                            $group = $gData['group'];
                            $stats = $gData['stats'];
                            $ratioCv = ($stats['ratio']['count'] > 1 && $stats['ratio']['mean'] != 0) ? $stats['ratio']['cv'] : null;
                        @endphp
                        <div class="p-3 rounded-3 mb-3 border bg-white shadow-sm" style="border-left: 4px solid #ec4899 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark">{{ $group->name }}</span>
                                @if ($group->unit)
                                    <span class="badge badge-unit">{{ $group->unit }}</span>
                                @endif
                            </div>

                            <!-- Primary Highlight: CV % -->
                            <div class="p-2 rounded bg-light mb-2 text-center">
                                <div class="text-uppercase text-secondary small fw-bold" style="font-size: 0.75rem;">Key Metric: T/C Ratio CV %</div>
                                <div class="fs-4 fw-bold" style="color: #be185d;">
                                    {{ $ratioCv !== null ? number_format($ratioCv, 2) . '%' : 'N/A' }}
                                </div>
                            </div>

                            <div class="row text-center g-2 small">
                                <div class="col-4 border-end">
                                    <span class="d-block text-muted">Mean C</span>
                                    <strong class="text-dark">{{ $stats['c']['count'] > 0 ? number_format($stats['c']['mean'], 3) : '-' }}</strong>
                                </div>
                                <div class="col-4 border-end">
                                    <span class="d-block text-muted">Mean T</span>
                                    <strong class="text-dark">{{ $stats['t']['count'] > 0 ? number_format($stats['t']['mean'], 3) : '-' }}</strong>
                                </div>
                                <div class="col-4">
                                    <span class="d-block text-muted">Mean T/C</span>
                                    <strong class="text-success">{{ $stats['ratio']['count'] > 0 ? number_format($stats['ratio']['mean'], 3) : '-' }}</strong>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted fst-italic py-3 text-center">No test groups found for this device.</div>
                    @endforelse

                    <div class="mt-auto pt-3 text-end border-top">
                        <a href="{{ route('cubes.show', $cube) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                            <i class="bi bi-box-seam me-1"></i> Open Cube Details
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
