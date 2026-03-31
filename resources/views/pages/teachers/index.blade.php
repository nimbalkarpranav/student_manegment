@extends('layoute')

@section('content1')

 <div class="container page-inner mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chalkboard-teacher text-primary me-2"></i>
            Teachers
        </h2>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> New Teacher
        </a>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr class="bg-light">
                        <th class="ps-4 py-3">Teacher</th>
                        <th class="py-3">Subjects Assigned</th>
                        <th class="text-end pe-4 py-3">Manage</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td class="ps-4 align-middle">
                            <strong>{{ $teacher->name }}</strong>
                        </td>
                        <td class="align-middle">
                            @forelse($teacher->subjects as $sub)
                                <span class="badge bg-light text-dark border me-1 mb-1">
                                    {{ $sub->name }}
                                </span>
                            @empty
                                <span class="text-muted small">No subjects</span>
                            @endforelse
                        </td>
                        <td class="text-end pe-4 align-middle">
                            <a href="{{ route('teachers.assign-subjects', $teacher->id) }}"
                               class="btn btn-sm btn-primary">
                                <i class="fas fa-plus-circle me-1"></i> Assign Subjects
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
