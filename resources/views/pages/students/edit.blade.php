@extends('layoute')

@section('content1')
<div class="page-inner mt-4">
     <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-3">Edit Student</h3>

        </div>
        <a href="{{ route('student.index') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to List
        </a>
    </div>

     <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fa fa-user-edit me-2"></i>Edit Student Details
                    </h4>
                </div>

                <div class="card-body">
                     @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> There were some problems with your input.
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                     <form action="{{ route('student.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">User Name</label>
                                <input type="text" name="user_name" class="form-control"
                                       value="{{ old('user_name', $student->user_name) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email', $student->email) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Password (leave blank if not changing)</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter new password">
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="hidden" id="role" class="form-control" name="role"  value="student" >

                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-semibold">Profile Image</label><br>
                                @if($student->img)
                                    <img src="{{ asset('storage/' . $student->img) }}"
                                         width="80" height="80" class="rounded-circle border mb-2" id="preview">
                                @else
                                    <img id="preview" width="80" height="80" class="rounded-circle border mb-2 d-none">
                                @endif
                                <input type="file" name="img" class="form-control" id="imgInput">
                            </div>

                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fa fa-save me-1"></i> Update Student
                                </button>
                            </div>
                        </div>
                    </form>
                 </div>
            </div>
        </div>
    </div>
</div>


@endsection
