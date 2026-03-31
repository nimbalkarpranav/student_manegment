@extends('layoute')

@section('content1')
<div class="container page-inner mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">
                        <i class="fas fa-chalkboard-teacher text-primary me-2"></i>
                        Add New Teacher
                    </h4>

                    <form method="POST" action="{{ route('teachers.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       placeholder="Enter teacher name"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="email@example.com"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile</label>
                                <input type="text"
                                       name="mobile"
                                       class="form-control"
                                       placeholder="Phone number"
                                       required>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label">Password</label>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Create password"
                                       required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="{{ route('teachers.index') }}" class="btn btn-outline-secondary">
                                Back to List
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-check me-1"></i> Save Teacher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border-radius: 10px;
}

.card-body {
    padding: 2rem;
}

.form-control {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 10px 15px;
    transition: border-color 0.3s;
}

.form-control:focus {
    border-color: #4a6cf7;
    box-shadow: 0 0 0 0.2rem rgba(74, 108, 247, 0.1);
}

.btn {
    border-radius: 6px;
    padding: 10px 20px;
}

.card-title {
    color: #333;
    font-weight: 600;
}
</style>
@endsection
