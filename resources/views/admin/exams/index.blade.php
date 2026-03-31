@extends('layoute')

@section('content1')
<div class="container-fluid py-4">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 fw-bold text-primary mb-1">
                <i class="fas fa-clipboard-check me-2"></i>Exams Management
            </h2>
            <p class="text-muted mb-0">Manage and organize all your exams in one place</p>
        </div>

        {{-- Create Exam Button --}}
        <a href="{{ url('exams/create') }}" class="btn btn-primary btn-lg shadow-sm">
            <i class="fas fa-plus-circle me-2"></i>Create New Exam
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fs-4"></i>
                <div>
                    <h5 class="alert-heading mb-1">Success!</h5>
                    {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Exams
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $exams->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Active Exams
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ $exams->where('status', true)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Average Duration
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ $exams->avg('duration_minutes') ?? 0 }} min
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Pass Rate (Avg)
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ number_format($exams->avg(function($exam) { return ($exam->pass_marks / $exam->total_marks) * 100; }) ?? 0, 1) }}%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Exams Table --}}
    <div class="card shadow border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list-alt me-2"></i>All Exams
                </h5>
                <div class="input-group w-25">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control border-start-0"
                           placeholder="Search exams...">
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="examsTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Exam Title</th>
                            <th>Section</th>
                            <th>Duration</th>
                            <th>Total Marks</th>
                            <th>Pass Marks</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                            <tr class="exam-row">
                                <td class="ps-4 fw-bold text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-circle symbol-40px me-3">
                                            <div class="symbol-label bg-light-primary">
                                                <i class="fas fa-file-alt text-primary"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $exam->title }}</h6>
                                            <small class="text-muted">ID: {{ $exam->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-layer-group me-1"></i>
                                        {{ $exam->section->tital ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock text-info me-2"></i>
                                        <span class="fw-bold">{{ $exam->duration_minutes }} min</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary rounded-pill px-3 py-1">
                                        {{ $exam->total_marks }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $percentage = $exam->total_marks > 0
                                            ? round(($exam->pass_marks / $exam->total_marks) * 100, 1)
                                            : 0;
                                    @endphp
                                    <div>
                                        <span class="fw-bold">{{ $exam->pass_marks }}</span>
                                        <small class="text-muted">({{ $percentage }}%)</small>
                                    </div>
                                </td>
                                <td>
                                    @if($exam->status)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i>Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2">
                                            <i class="fas fa-times-circle me-1"></i>Inactive
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ url('/admin/exams/'.$exam->id.'/questions') }}"
                                           class="btn btn-sm btn-info btn-icon"
                                           data-bs-toggle="tooltip"
                                           title="Manage Questions">
                                            <i class="fas fa-question-circle"></i>
                                        </a>

                                        <a href="#"
                                           class="btn btn-sm btn-warning btn-icon"
                                           data-bs-toggle="tooltip"
                                           title="Edit Exam">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <button type="button"
                                                class="btn btn-sm btn-danger btn-icon delete-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal"
                                                data-id="{{ $exam->id }}"
                                                data-title="{{ $exam->title }}"
                                                title="Delete Exam">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>

                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light btn-icon"
                                                    type="button"
                                                    data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <i class="fas fa-eye me-2"></i>Preview
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <i class="fas fa-copy me-2"></i>Duplicate
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#">
                                                        <i class="fas fa-power-off me-2"></i>
                                                        @if($exam->status)
                                                            Deactivate
                                                        @else
                                                            Activate
                                                        @endif
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="text-center py-5">
                                        <div class="mb-4">
                                            <i class="fas fa-file-alt fa-4x text-muted opacity-25"></i>
                                        </div>
                                        <h5 class="text-muted mb-3">No exams found</h5>
                                        <p class="text-muted mb-4">Get started by creating your first exam</p>
                                        <a href="{{ url('exams/create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus-circle me-2"></i>Create First Exam
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

              
     </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <p>Are you sure you want to delete the exam "<span id="examTitle" class="fw-bold"></span>"?</p>
                <p class="text-muted small mb-0">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    This action cannot be undone. All associated questions and results will be deleted.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Exam</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .symbol {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .symbol-circle {
        border-radius: 50%;
    }

    .symbol-40px {
        width: 40px;
        height: 40px;
    }

    .symbol-label {
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 500;
        color: #5e6278;
        background-color: #f5f8fa;
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
    }

    .exam-row:hover {
        background-color: rgba(67, 97, 238, 0.02) !important;
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom-width: 1px;
    }

    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .border-start {
        border-left-width: 4px !important;
    }

    .dropdown-menu {
        border-radius: 8px;
        border: 1px solid #e9ecef;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
</style>

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('.exam-row');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    // Delete modal
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const examId = button.getAttribute('data-id');
        const examTitle = button.getAttribute('data-title');

        document.getElementById('examTitle').textContent = examTitle;
        document.getElementById('deleteForm').action = `/admin/exams/${examId}`;
    });

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection
