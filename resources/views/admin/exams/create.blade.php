@extends('layoute')
@section('content1')

<div class="page-inner mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Create New Exam</h4>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="/admin/exams" id="examForm">
                        @csrf

                        <div class="mb-4">
                            <label for="section_id" class="form-label fw-semibold">
                                <i class="fas fa-layer-group me-2 text-primary"></i>Select Section
                            </label>
                            <select name="section_id" id="section_id" class="form-select form-select-lg shadow-sm">
                                <option value="" selected disabled>Choose a section...</option>
                                @foreach($sections as $section)
                                <option value="{{ $section->id }}">{{ $section->tital }}</option>
                                @endforeach
                            </select>
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle text-info me-1"></i>
                                Select the course section for this exam
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                <i class="fas fa-heading me-2 text-primary"></i>Exam Title
                            </label>
                            <input type="text"
                                   name="title"
                                   id="title"
                                   class="form-control form-control-lg shadow-sm"
                                   placeholder="Enter exam title">
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle text-info me-1"></i>
                                Enter a descriptive title for the exam
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="duration_minutes" class="form-label fw-semibold">
                                    <i class="fas fa-clock me-2 text-primary"></i>Duration (Minutes)
                                </label>
                                <div class="input-group input-group-lg shadow-sm">
                                    <input type="number"
                                           name="duration_minutes"
                                           id="duration_minutes"
                                           class="form-control"
                                           placeholder="e.g., 120"
                                           min="1">
                                    <span class="input-group-text bg-light">mins</span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="total_marks" class="form-label fw-semibold">
                                    <i class="fas fa-star me-2 text-primary"></i>Total Marks
                                </label>
                                <input type="number"
                                       name="total_marks"
                                       id="total_marks"
                                       class="form-control form-control-lg shadow-sm"
                                       placeholder="e.g., 100"
                                       min="1">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="pass_marks" class="form-label fw-semibold">
                                <i class="fas fa-check-circle me-2 text-primary"></i>Passing Marks
                            </label>
                            <div class="input-group input-group-lg shadow-sm">
                                <input type="number"
                                       name="pass_marks"
                                       id="pass_marks"
                                       class="form-control"
                                       placeholder="Minimum marks to pass"
                                       min="0">
                                <span class="input-group-text bg-light">marks</span>
                            </div>
                            <div class="form-text mt-2">
                                <i class="fas fa-percentage text-info me-1"></i>
                                <span id="passPercentage">0% of total marks</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                            <button type="reset" class="btn btn-outline-secondary btn-lg px-4 me-2">
                                <i class="fas fa-redo me-2"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-plus-circle me-2"></i>Create Exam
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light py-3">
                    <div class="row">
                        <div class="col">
                            <small class="text-muted">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                All fields are required
                            </small>
                        </div>
                        <div class="col text-end">
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ date('F d, Y') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 15px;
        border: none;
    }

    .card-header {
        border-radius: 15px 15px 0 0 !important;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #dee2e6;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        transform: translateY(-2px);
    }

    .form-label {
        color: #2c3e50;
    }

    .btn-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
        border-radius: 10px;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    }

    .btn-outline-secondary:hover {
        transform: translateY(-2px);
    }

    .input-group-text {
        border-radius: 0 10px 10px 0;
    }

    .input-group .form-control {
        border-radius: 10px 0 0 10px;
    }
</style>

<script>
    // Calculate pass percentage
    document.getElementById('total_marks').addEventListener('input', calculatePercentage);
    document.getElementById('pass_marks').addEventListener('input', calculatePercentage);

    function calculatePercentage() {
        const total = document.getElementById('total_marks').value;
        const pass = document.getElementById('pass_marks').value;

        if(total > 0 && pass > 0) {
            const percentage = ((pass / total) * 100).toFixed(1);
            document.getElementById('passPercentage').textContent = `${percentage}% of total marks`;

            // Color code based on percentage
            const passElem = document.getElementById('passPercentage');
            if(percentage < 33) {
                passElem.className = 'text-danger';
            } else if(percentage < 50) {
                passElem.className = 'text-warning';
            } else if(percentage < 70) {
                passElem.className = 'text-primary';
            } else {
                passElem.className = 'text-success';
            }
        }
    }

    // Form validation
    document.getElementById('examForm').addEventListener('submit', function(e) {
        const section = document.getElementById('section_id');
        const title = document.getElementById('title');

        if(!section.value) {
            e.preventDefault();
            alert('Please select a section');
            section.focus();
            return;
        }

        if(!title.value.trim()) {
            e.preventDefault();
            alert('Please enter an exam title');
            title.focus();
            return;
        }
    });
</script>

@endsection
