@extends('layoute')

@section('content1')
<br><br><br>
  <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
<div class="page-inner mt-4">


     <div class="row justify-content-center">
        <div class="col-md-25">
            <div class="card shadow-sm border-0">
                                    <div class="card-header  d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Add Student  </h4>
                    <a href="{{ route('student.index') }}" class="btn btn-primary  ">
                        <i class="fa fa-arrow-left me-1"></i> Student List
                    </a>
                </div>

                <div class="card-body">

                    {{-- Validation Errors --}}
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

                     <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">User Name</label>
                                <input type="text" name="user_name" class="form-control" placeholder="Enter full name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>

                            <div class="col-md-6 mb-3">

                                <input type="hidden" id="student" class="form-control" name="role" value="student">
                            </div>

                            
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-semibold">Profile Image</label>
                                <input type="file" name="img" class="form-control">
                            </div>

                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fa fa-save me-1"></i> Save Student
                                </button>
                            </div>
                        </div>
                    </form>
                 </div>
            </div>
        </div>
    </div>
</div>
        </div></div>

@endsection
