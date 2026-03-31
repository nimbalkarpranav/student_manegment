@extends('layoute')

@section('content1')
<br><br>
<div class="page-inner mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">

                <div class="card-header  d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Add Course</h4>
                    <a href="{{ route('corse.index') }}" class="btn btn-primary">
                        <i class="fa fa-arrow-left me-1"></i> Back to Courses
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

                    <form action="{{ route('corse.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
<div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Course Title</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter course title" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="img" class="form-label">Image</label>
                            <input type="file" name="img" id="img" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="dis" class="form-label">Description</label>
                            <textarea name="dis" class="form-control" id="dis" placeholder="Enter course description"></textarea>
                        </div>

                                              <div class="form-group mb-3">
                            <label for="sell_price" class="form-label">Sell Price</label>
                            <input type="text" name="sellprice" id="sell_price" class="form-control" placeholder="Enter sell price" required>
                        </div>

                            <div class="form-group mb-3">
                            <label for="mrp" class="form-label">MRP</label>
                            <input type="text" name="mrp" id="mrp" class="form-control" placeholder="Enter MRP" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="sub_id" class="form-label">Subjects</label>
                            <div class="form-check">
                                @foreach($subjects as $subject)
                                    <div class="form-check">
                                        <input
                                            type="checkbox"
                                            name="sub_id[]"
                                            class="form-check-input"
                                            value="{{ $subject->id }}"
                                            id="sub_id_{{ $subject->id }}"
                                            {{ in_array($subject->id, old('sub_id', [])) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="sub_id_{{ $subject->id }}">
                                            {{ $subject->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                         </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">
                                <i class="fa fa-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save"></i> Save
                            </button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
