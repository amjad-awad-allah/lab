@extends('layouts.app')

@section('title', 'Cube ' . $cube->serial_number)

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('cubes.index') }}" class="text-decoration-none"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Cube {{ $cube->serial_number }}</li>
        </ol>
    </nav>

    <!-- Cube Detail Header Card -->
    <div class="card card-custom p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary text-white p-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-box-seam fs-2"></i>
                </div>
                <div>
                    <h1 class="h3 fw-bold mb-1">Serial Number: {{ $cube->serial_number }}</h1>
                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted">
                        <span><i class="bi bi-tag me-1"></i><strong>Lot Number:</strong> {{ $cube->lot_number ?? 'N/A' }}</span>
                        <span><i class="bi bi-calendar3 me-1"></i><strong>Created:</strong> {{ $cube->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                </div>
            </div>
            <div>
                <button type="button" class="btn btn-gradient-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#createTestGroupModal">
                    <i class="bi bi-plus-lg me-1"></i> Create Test Group
                </button>
            </div>
        </div>
    </div>

    <!-- Test Groups Section -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-folder-check text-primary me-2"></i>Test Groups ({{ $cube->testGroups->count() }})</h4>
    </div>

    <div class="row g-4">
        @forelse ($cube->testGroups as $group)
            @php
                $percentage = $group->number_of_tests > 0 ? round(($group->filled_tests_count / $group->number_of_tests) * 100) : 0;
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0 text-truncate" title="{{ $group->name }}">
                                <a href="{{ route('test_groups.show', $group) }}" class="text-dark text-decoration-none">
                                    {{ $group->name }}
                                </a>
                            </h5>
                            @if ($group->unit)
                                <span class="badge badge-unit"><i class="bi bi-ruler me-1"></i>{{ $group->unit }}</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-clock me-1"></i>Created: {{ $group->created_at->format('Y-m-d H:i') }}
                        </p>

                        <!-- Progress Bar -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center small fw-semibold text-secondary mb-1">
                                <span>Recorded Tests</span>
                                <span>{{ $group->filled_tests_count }} / {{ $group->number_of_tests }} ({{ $percentage }}%)</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar {{ $percentage === 100 ? 'bg-success' : 'bg-primary' }}" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('test_groups.show', $group) }}" class="btn btn-sm btn-primary fw-semibold">
                            <i class="bi bi-folder2-open me-1"></i> View Tests & Stats
                        </a>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editGroupModal{{ $group->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteGroupModal{{ $group->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Group Modal -->
            <div class="modal fade" id="editGroupModal{{ $group->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start">
                        <form action="{{ route('test_groups.update', $group) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Test Group</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Group Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $group->name) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Unit of Measurement (Optional)</label>
                                    <input type="text" name="unit" class="form-control" placeholder="e.g. mg/ml, nm, %, seconds" value="{{ old('unit', $group->unit) }}">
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

            <!-- Delete Group Modal -->
            <div class="modal fade" id="deleteGroupModal{{ $group->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start">
                        <form action="{{ route('test_groups.destroy', $group) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Confirm Delete</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body py-4">
                                <p class="mb-0">Are you sure you want to delete Test Group <strong>{{ $group->name }}</strong>?</p>
                                <small class="text-danger">This will permanently delete all {{ $group->number_of_tests }} test entries and attached photos.</small>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger fw-semibold">Delete Test Group</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-custom text-center py-5">
                    <i class="bi bi-folder-plus fs-1 text-secondary opacity-50 d-block mb-2"></i>
                    <h5 class="fw-semibold mb-1">No Test Groups Yet</h5>
                    <p class="text-muted mb-3">Create your first test group for this Cube device to start recording measurements.</p>
                    <div>
                        <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createTestGroupModal">
                            <i class="bi bi-plus-lg me-1"></i> Create Test Group
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Create Test Group Modal -->
    <div class="modal fade" id="createTestGroupModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('test_groups.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="cube_id" value="{{ $cube->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold"><i class="bi bi-folder-plus text-primary me-2"></i>Create New Test Group</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Group Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Sample A, Batch 1" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Unit of Measurement (Optional)</label>
                            <input type="text" name="unit" class="form-control" placeholder="e.g. mg/ml, nm, %, seconds" value="{{ old('unit') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Number of Required Tests (N) <span class="text-danger">*</span></label>
                            <input type="number" name="number_of_tests" class="form-control" min="1" max="200" placeholder="e.g. 5 or 10" value="{{ old('number_of_tests', 5) }}" required>
                            <div class="form-text">The system will automatically generate test entries #1 to #N.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-check-lg me-1"></i> Generate Test Entries</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
