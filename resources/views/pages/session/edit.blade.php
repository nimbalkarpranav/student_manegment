@extends('layoute')

@section('content1')
<br><br><br>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fa fa-edit me-2"></i> Edit Session Details
                    </h4>
                    <a href="{{ route('session.index') }}" class="btn btn-light btn-sm">
                        <i class="fa fa-arrow-left me-1"></i> Back
                    </a>
                </div>

                <div class="card-body">
                     @if ($errors->any())
                        <div class="alert alert-danger">   
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                     <form action="{{ route('session.update', $session->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">

                             <div class="col-md-6">
                                <label for="titel" class="form-label fw-semibold">Title</label>
                                <input type="text" id="titel" name="titel" class="form-control"
                                    value="{{ old('titel', $session->titel) }}" placeholder="Enter session title"  >
                            </div>

                             <div class="col-md-6">
                                <label for="type" class="form-label fw-semibold">Type</label>
                                <input type="text" id="type" name="type" class="form-control"
                                    value="{{ old('type', $session->type) }}" placeholder="Enter type"  >
                            </div>

                             <div class="col-md-6">
                                <label class="form-label fw-semibold">Video (URL)</label>
                                @if($session->video)
                                    <div class="mb-2">
                                        <a href="{{ $session->video }}" target="_blank" class="text-decoration-none text-primary">
                                            <i class="fa fa-play-circle me-1"></i> View Current Video
                                        </a>
                                    </div>
                                @endif
                                <input type="url" name="video" class="form-control"
                                    placeholder="Enter video URL (e.g., https://youtube.com/...)" value="{{ old('video', $session->video) }}">
                            </div>

                             <div class="col-md-6">
                                <label class="form-label fw-semibold">PDF</label>
                                @if($session->pdf)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $session->pdf) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                            <i class="fa fa-file-pdf me-1 text-danger"></i> View PDF
                                        </a>
                                    </div>
                                @else
                                    <p class="text-muted small mb-2">No PDF uploaded</p>
                                @endif
                                <input type="file" name="pdf" class="form-control">
                            </div>

                             <div class="col-md-6">
                                <label class="form-label fw-semibold">Task</label>
                                <input type="text" name="task" class="form-control"
                                    value="{{ old('task', $session->task) }}" placeholder="Enter task details">
                            </div>

                             <div class="col-md-6">
                                <label class="form-label fw-semibold">Exam</label>
                                <input type="text" name="exam" class="form-control"
                                    value="{{ old('exam', $session->exam) }}" placeholder="Enter exam details"  >
                            </div>

                        </div>

                         <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('session.index') }}" class="btn btn-secondary me-2">
                                <i class="fa fa-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save me-1"></i> Update Session
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
