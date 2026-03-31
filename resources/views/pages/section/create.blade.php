@extends('layoute')

@section('content1')
<br><br>
<div class="page-inner mt-4">
    <div class="row justify-content-center">
        <div class="col-md-15">
            <div class="card shadow">

                <div class="card-header  d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Add section</h4>
                    <a href="{{ route('subject.index') }}" class="btn btn-primary  ">
                        <i class="fa fa-arrow-left me-1"></i> section List
                    </a>
                </div>
                <div class="card-body">
                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Add Section Form --}}
                    <form action="{{ route('section.store', $selectedSubjectId ?? '') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="tital" class="form-label">Section Title</label>
                            <input type="text" name="tital" id="tital" class="form-control" placeholder="Enter section title" value="{{ old('tital') }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="dis" class="form-label">Description</label>
                            <textarea name="dis" class="form-control" id=""></textarea>

                            {{-- <input type="text" name="dis" id="dis" class="form-control" placeholder="Enter description" value="{{ old('dis') }}" required> --}}
                        </div>

                        <div class="form-group mb-4">
                            <label for="sub_id" class="form-label">Subject</label>
                            <select name="sub_id" id="sub_id" class="form-control" required>
                                <option value="">-- Select Subject --</option>
                                @foreach($sub as $role)
                                    <option value="{{ $role->id }}"
                                        {{ (old('sub_id') ?? ($selectedSubjectId ?? '')) == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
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
@endsection
