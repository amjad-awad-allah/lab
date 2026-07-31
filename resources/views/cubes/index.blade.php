@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Dashboard Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Cube Devices Dashboard</h1>
            <p class="text-muted mb-0">Record dual measurements (C & T), manage colors, compare devices, and export reports.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('export.excel') }}" class="btn btn-success fw-semibold shadow-sm">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export to Excel (with Images)
            </a>
            <a href="{{ route('export.csv') }}" class="btn btn-outline-success fw-semibold shadow-sm">
                <i class="bi bi-file-earmark-text me-1"></i> Export CSV
            </a>
            <button type="button" class="btn btn-gradient-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#createCubeModal">
                <i class="bi bi-plus-lg me-1"></i> Register New Cube
            </button>
        </div>
    </div>

    <!-- Summary Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Total Cubes</div>
                    <div class="stat-value">{{ number_format($totalCubes) }}</div>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle fs-4">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-3 d-flex align-items-center justify-content-between" style="border-left-color: #8b5cf6;">
                <div>
                    <div class="stat-label">Test Groups</div>
                    <div class="stat-value">{{ number_format($totalTestGroups) }}</div>
                </div>
                <div class="p-3 rounded-circle fs-4" style="color: #8b5cf6; background-color: rgba(139, 92, 246, 0.1);">
                    <i class="bi bi-folder-check"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-3 d-flex align-items-center justify-content-between" style="border-left-color: #10b981;">
                <div>
                    <div class="stat-label">Total Measurements (C & T)</div>
                    <div class="stat-value">{{ number_format($totalMeasurements) }}</div>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle fs-4">
                    <i class="bi bi-calculator"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Multi-Cube Action Form Wrapper -->
    <form id="multiCubeForm" action="{{ route('cubes.compare') }}" method="POST">
        @csrf

        <!-- Filter & Batch Action Bar -->
        <div class="card card-custom p-3 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="flex-grow-1">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Search by Serial Number or Lot Number...">
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary fw-semibold" id="compareBtn" disabled>
                        <i class="bi bi-diagram-3 me-1"></i> Compare Selected (<span id="selectedCount">0</span>)
                    </button>
                    <button type="button" class="btn btn-success fw-semibold" id="exportSelectedExcelBtn" disabled onclick="exportSelectedExcel()">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel with Images
                    </button>
                    <button type="button" class="btn btn-outline-success fw-semibold" id="exportSelectedBtn" disabled onclick="exportSelectedCsv()">
                        <i class="bi bi-download me-1"></i> Export CSV
                    </button>
                </div>
            </div>
        </div>

        <!-- Cubes Table -->
        <div class="card card-custom overflow-hidden mb-4">
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle mb-0" id="cubesTable">
                    <thead>
                        <tr>
                            <th style="width: 40px;" class="text-center">
                                <input type="checkbox" class="form-check-input" id="selectAllCubes">
                            </th>
                            <th>Color Tag & Serial</th>
                            <th>Lot Number</th>
                            <th class="text-center">Test Groups</th>
                            <th class="text-center">Measurements</th>
                            <th>Created Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cubes as $cube)
                            <tr class="cube-row" data-serial="{{ strtolower($cube->serial_number) }}" data-lot="{{ strtolower($cube->lot_number ?? '') }}">
                                <td class="text-center">
                                    <input type="checkbox" name="cube_ids[]" value="{{ $cube->id }}" class="form-check-input cube-checkbox">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle d-inline-block border shadow-sm" style="width: 18px; height: 18px; background-color: {{ $cube->color ?? '#3b82f6' }};"></span>
                                        <a href="{{ route('cubes.show', $cube) }}" class="fw-bold text-decoration-none text-dark fs-6">
                                            {{ $cube->serial_number }}
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    @if ($cube->lot_number)
                                        <span class="badge bg-light text-dark border"><i class="bi bi-tag me-1"></i>{{ $cube->lot_number }}</span>
                                    @else
                                        <span class="text-muted fst-italic">N/A</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">
                                        {{ $cube->test_groups_count }} {{ Str::plural('Group', $cube->test_groups_count) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-semibold">
                                        {{ $cube->total_measurements_count }} recorded
                                    </span>
                                </td>
                                <td>
                                    <span class="text-secondary small">
                                        <i class="bi bi-calendar3 me-1"></i>{{ $cube->created_at->format('Y-m-d H:i') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('cubes.show', $cube) }}" class="btn btn-outline-primary" title="Open Cube">
                                            <i class="bi bi-folder2-open me-1"></i> Open
                                        </a>
                                        <a href="{{ route('export.pdf.cube', $cube) }}" target="_blank" class="btn btn-outline-secondary" title="Export PDF Report">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editCubeModal{{ $cube->id }}" title="Edit Cube">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCubeModal{{ $cube->id }}" title="Delete Cube">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                    <span>No Cubes found. Click <strong>Register New Cube</strong> to create your first device record.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($cubes->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $cubes->links() }}
                </div>
            @endif
        </div>
    </form>

    <!-- Modals for Editing and Deleting Cubes -->
    @foreach ($cubes as $cube)
        <!-- Edit Cube Modal -->
        <div class="modal fade" id="editCubeModal{{ $cube->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-start">
                    <form action="{{ route('cubes.update', $cube) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Cube</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Serial Number <span class="text-danger">*</span></label>
                                <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number', $cube->serial_number) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Lot Number (Optional)</label>
                                <input type="text" name="lot_number" class="form-control" value="{{ old('lot_number', $cube->lot_number) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Cube Identifier Color</label>
                                <div class="d-flex align-items-center gap-3">
                                    <input type="color" name="color" class="form-control form-control-color" value="{{ old('color', $cube->color ?? '#3b82f6') }}" title="Choose Cube color">
                                    <span class="text-muted small">Choose a custom color tag for this Cube device.</span>
                                </div>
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

        <!-- Delete Cube Modal -->
        <div class="modal fade" id="deleteCubeModal{{ $cube->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-start">
                    <form action="{{ route('cubes.destroy', $cube) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Confirm Delete</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body py-4">
                            <p class="mb-0">Are you sure you want to delete Cube <strong>{{ $cube->serial_number }}</strong>?</p>
                            <small class="text-danger">This will permanently delete all associated test groups, test values, and stored photos.</small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger fw-semibold">Delete Cube</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Create Cube Modal -->
    <div class="modal fade" id="createCubeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('cubes.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold"><i class="bi bi-box-seam text-primary me-2"></i>Register New Cube</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Serial Number <span class="text-danger">*</span></label>
                            <input type="text" name="serial_number" class="form-control" placeholder="e.g. CUBE-2026-001" value="{{ old('serial_number') }}" required>
                            <div class="form-text">Must be unique for each Cube device.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Lot Number (Optional)</label>
                            <input type="text" name="lot_number" class="form-control" placeholder="e.g. LOT-A984" value="{{ old('lot_number') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Cube Identifier Color</label>
                            <div class="d-flex align-items-center gap-3">
                                <input type="color" name="color" class="form-control form-control-color" value="{{ old('color', '#3b82f6') }}" title="Choose Cube color">
                                <span class="text-muted small">Visually distinguish this Cube device in reports & charts.</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-check-lg me-1"></i> Create Cube</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const selectAll = document.getElementById('selectAllCubes');
        const checkboxes = document.querySelectorAll('.cube-checkbox');
        const compareBtn = document.getElementById('compareBtn');
        const exportSelectedBtn = document.getElementById('exportSelectedBtn');
        const selectedCount = document.getElementById('selectedCount');
        const searchInput = document.getElementById('searchInput');

        function updateSelectionState() {
            const checked = Array.from(checkboxes).filter(cb => cb.checked);
            selectedCount.textContent = checked.length;
            compareBtn.disabled = checked.length === 0;
            exportSelectedBtn.disabled = checked.length === 0;
            const exportExcelBtn = document.getElementById('exportSelectedExcelBtn');
            if (exportExcelBtn) exportExcelBtn.disabled = checked.length === 0;
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                updateSelectionState();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateSelectionState);
        });

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const term = this.value.toLowerCase().trim();
                document.querySelectorAll('.cube-row').forEach(row => {
                    const serial = row.getAttribute('data-serial');
                    const lot = row.getAttribute('data-lot');
                    if (serial.includes(term) || lot.includes(term)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    });

    function exportSelectedExcel() {
        const checked = Array.from(document.querySelectorAll('.cube-checkbox:checked')).map(cb => cb.value);
        if (checked.length > 0) {
            window.location.href = "{{ route('export.excel') }}?cube_ids=" + checked.join(',');
        }
    }

    function exportSelectedCsv() {
        const checked = Array.from(document.querySelectorAll('.cube-checkbox:checked')).map(cb => cb.value);
        if (checked.length > 0) {
            window.location.href = "{{ route('export.csv') }}?cube_ids=" + checked.join(',');
        }
    }
</script>
@endpush
