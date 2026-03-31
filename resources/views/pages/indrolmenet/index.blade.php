@extends('layoute')

@section('content1')
@viteReactRefresh
<br>

<div class="page-inner mt-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">

        {{-- HEADER SECTION --}}
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Enrollment List</h4>

            <div class="d-flex align-items-center">

                {{-- SEARCH BAR --}}
                <form action="{{ route('indrelmenet.index') }}" method="GET" class="d-flex me-2">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                           class="form-control form-control-sm me-2"
                           placeholder="Search student or course"
                           style="width: 220px;">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fa fa-search"></i>
                    </button>
                </form>

                {{-- ADD ENROLLMENT --}}
                <a href="{{ route('indrelmenet.create') }}" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Add Enrollment
                </a>
            </div>
        </div>

        {{-- TABLE SECTION --}}
        <div class="card-body">
            @if($index->isEmpty())
                <p class="text-center text-muted">No enrollments found.</p>

            @else
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Sell Price</th>
                                <th>MRP</th>
                                <th>Status</th>
                                <th width="120px">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($index as $enroll)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>


                                <td>
                                    <strong>{{ $enroll->student->user_name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $enroll->student->email ?? '' }}
                                    </small>
                                </td>

                                
                                <td>{{ $enroll->course->name ?? 'Unknown' }}</td>

                                {{-- Prices --}}
                                <td class="text-success fw-bold">
                                    ₹{{ number_format($enroll->sell_price, 2) }}
                                </td>

                                <td class="text-danger fw-bold">
                                    ₹{{ number_format($enroll->mrp, 2) }}
                                </td>

                                {{-- STATUS DROPDOWN --}}
                                <td class="text-center">
                                    <form action="{{ route('indrelmenet.updateStatus', $enroll->id) }}"
                                          method="POST">
                                        @csrf

                                        <select name="status"
                                            class="form-select form-select-sm fw-semibold"
                                            onchange="this.form.submit()"
                                            style="width:130px;">
                                            <option value="pending"  {{ $enroll->status=='pending' ? 'selected' : '' }}>
                                                🟡 Pending
                                            </option>

                                            <option value="accepted" {{ $enroll->status=='accepted' ? 'selected' : '' }}>
                                                🟢 Accepted
                                            </option>

                                            <option value="rejected" {{ $enroll->status=='rejected' ? 'selected' : '' }}>
                                                🔴 Rejected
                                            </option>
                                        </select>
                                    </form>
                                </td>

                                {{-- ACTION BUTTONS --}}
                                <td class="text-center">
                                    <a href="{{ route('indrelmenet.edit', $enroll->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('indrelmenet.destroy', $enroll->id) }}"
                                          method="POST" style="display:inline-block;"
                                          onsubmit="return confirm('Are you sure to delete?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                </div>
            @endif
        </div>
    </div>

</div>

@push('scripts')
<script>
    $(document).ready(function () {
        $('#basic-datatables').DataTable({
            "pageLength": 10,
            "order": [[0, "asc"]],
        });
    });
</script>
@endpush

@endsection
