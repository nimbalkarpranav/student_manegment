@extends('layoute')

@section('content1')
<br><br>
<div class="page-inner mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Add  Indrlment </h4>
                    <a href="{{ route('indrelmenet.index') }}" class="btn btn-primary">
                        <i class="fa fa-arrow-left me-1"></i> Back to Indrlment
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

                    <form action="{{ route('indrelmenet.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Row Layout -->
                        <div class="row">
                            <!-- Student -->
                            <div class="col-md-3 mb-3">
                                <label for="student_id" class="form-label">Student</label>
                                <select name="student_id" id="student_id" class="form-control">
                                    <option value="">-- Select Student --</option>
                                    @foreach($student as $role)
                                        <option value="{{ $role->id }}"
                                            {{ (old('student_id') ?? $selectedStudentId ?? '') == $role->id ? 'selected' : '' }}>
                                            {{ $role->user_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Course -->
                            <div class="col-md-3 mb-3">
                                <label for="cores_id" class="form-label">Course</label>
                                <select name="cores_id" id="cores_id" class="form-control">
                                    <option value="">-- Select Course --</option>
                                    @foreach($coress as $role)
                                        <option
                                            value="{{ $role->id }}"
                                            data-sellprice="{{ $role->sellprice }}"
                                            data-mrp="{{ $role->mrp }}"
                                            {{ (old('cores_id') ?? $selectedCourseId ?? '') == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="col-md-3 mb-3">
                                <label for="sell_price" class="form-label">Sell Price</label>
                                <input type="text" name="sell_price" id="sell_price" class="form-control" placeholder="Enter sell price" required>
                            </div>

                             <div class="col-md-3 mb-3">
                                <label for="mrp" class="form-label">MRP</label>
                                <input type="text" name="mrp" id="mrp" class="form-control" placeholder="Enter MRP" required>
                            </div>
                        </div>

                         <div class="d-flex justify-content-end mt-3">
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

<!-- Auto-fill Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const courseSelect = document.getElementById('cores_id');
    const sellPriceInput = document.getElementById('sell_price');
    const mrpInput = document.getElementById('mrp');

    courseSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const sellPrice = selectedOption.getAttribute('data-sellprice');
        const mrp = selectedOption.getAttribute('data-mrp');

        sellPriceInput.value = sellPrice || '';
        mrpInput.value = mrp || '';
    });
});
</script>
@endsection
