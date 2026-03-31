@extends('layoute')

@section('content1')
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
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Update Subject Details</h4>
                    <a href="{{ route('subject.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('subject.update', $subject->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Subject Name</label>
                            <input type="text" name="name" id="name"
                                   class="form-control"
                                   value="{{ old('name', $subject->name) }}"
                                   placeholder="Enter subject name" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="Dis" class="form-label">Description</label>
                            <input type="text" name="Dis" id="Dis"
                                   class="form-control"
                                   value="{{ old('Dis', $subject->Dis) }}"
                                   placeholder="Enter subject description" required>

                                {{-- <textarea name="Dis" class="form-control" id=""
                                 value="{{ old('Dis', $subject->Dis) }}"
                                   placeholder="Enter subject description" required></textarea> --}}

                        </div>

                        <div class="form-group mb-4">
                            <label for="img" class="form-label">Subject Image</label><br>
                            @if($subject->img)
                                <img src="{{ asset('storage/' . $subject->img) }}"
                                     alt="Subject Image"
                                     width="80" height="80"
                                     class="rounded-circle mb-3 border">
                            @endif
                            <input type="file" name="img" id="img" class="form-control">
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success btn-round px-4">
                                <i class="fa fa-save"></i> Update Subject
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
