@extends('layoute')

@section('content1')
<br><br>
<div class="page-inner">
    <div class="page-header">

    </div>

    <div class="row justify-content-center">
        <div class="col-md-15">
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

            <div class="card">
                <div class="card-header  d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Add Subject</h4>
                    <a href="{{ route('subject.index') }}" class="btn btn-primary  ">
                        <i class="fa fa-arrow-left me-1"></i> Subject List
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('subject.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Subject Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter subject name" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="Dis" class="form-label">Description</label>
                            <textarea name="Dis" class="form-control" id=""></textarea>
                            {{-- <input type="text" name="Dis" id="Dis" class="form-control" placeholder="Enter description" required> --}}
                        </div>

                        <div class="form-group mb-4">
                            <label for="img" class="form-label">Subject Image</label>
                            <input type="file" name="img" id="img" class="form-control">
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success btn-round px-4">
                                <i class="fa fa-save"></i> Save Subject
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
