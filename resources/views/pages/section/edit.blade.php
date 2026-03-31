@extends('layoute')

@section('content1')
<br><br><br>
<div class="container">
    <br>
          <div class="row justify-content-center">

        <div class="col-md-15">
            <div class="card shadow-sm border-0">
                                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fa fa-user-edit me-2"></i>Edit Section Details
                    </h4>
                </div>
<div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('section.update', $section->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Section Name</label>
            <input type="text" name="tital" class="form-control" value="{{ old('tital', $section->tital) }}" required>
        </div>

        <div class="mb-3">
            <label>Section discrepstion </label>
            <input type="text" name="dis" class="form-control" value="{{ old('dis', $section->dis) }}" required>
        </div>

            <div class="mb-3">
                <label for="sub_id" class="form-label">Subject:</label>
                <select name="sub_id" id="sub_id" class="form-control">
                    <option value="">-- Select subject --</option>
                    @foreach($sub as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

 <div class="mb-3">
                            <label class="form-label">Section Image</label>

                            @if($section->img)
                                <div class="mb-2">
                                    <img src="{{ asset('section/'.$section->img) }}"
                                         alt="Section Image"
                                         style="height:120px;border-radius:8px;border:1px solid #ddd;">
                                </div>
                            @endif

                            <input type="file" name="img" class="form-control">
                            <small class="text-muted">JPG, PNG, WEBP (Max 2MB)</small>
                        </div>


        <button class="btn btn-success">Update</button>
    </form>
</div>
</div>
</div>
         </div>
</div>
@endsection
