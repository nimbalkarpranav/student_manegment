@extends('layoute')

@section('content1')
@viteReactRefresh
<br>
<div class="container mt-5" id="react-app">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Courses</h4>

            <div class="d-flex align-items-center">
                <a href="{{ route('corse.create')}}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Add Course
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="basic-datatables" class="display table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Title</th>
                        <th>img</th>
                        <th>Subject Name</th>
                         <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $course->name }}</td>
                                                <td>
                        @if($course->img)
                            <img src="{{ asset('storage/' . $course->img) }}"
                                 alt="courses" width="45" height="45"
                                 class="rounded-circle">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </td>
                             <td>
                                @foreach(json_decode($course->sub_id) as $subjectId)
                                    @php
                                        $subject = \App\Models\Subject::find($subjectId);
                                    @endphp
                                    {{ $subject->name ?? 'Subject Not Found' }}<br>
                                @endforeach
                            </td>

                            <td>
                                 <a href="{{ route('corse.edit', $course->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fa fa-edit"></i>
                                </a>

                                 <form action="{{ route('corse.destroy', $course->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?')">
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
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#basic-datatables').DataTable();
    });
</script>
@endpush
@endsection
