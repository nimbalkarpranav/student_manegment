    @extends('layoute')

    @section('content1')
    @viteReactRefresh
    <br>
    <div class="page-inner mt-4">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Students</h4>

                <div class="d-flex align-items-center">
                    <form action="{{ route('student.index') }}" method="GET" class="d-flex me-2">
                        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm me-2" placeholder="Search by name or email" style="width: 200px;">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>

                    <a href="{{ route('student.create') }}" class="btn btn-sm btn-primary">
                        <i class="fa fa-plus"></i> Add Student
                    </a>
                </div>
            </div>

            <div class="card-body">
                @if($students->isEmpty())
                    <p class="text-center text-muted">No students found.</p>
                @else
                    <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Profile Image</th>
                                    <th>Student Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $city)
                                    @if ($city->role == 'student')
                                        <tr>
                                            <td>{{ $city->id }}</td>
                                            <td>
                                                <img src="{{ $city->img ? asset('storage/' . $city->img) : asset('public/img/default.png') }}"
                                                    alt="Profile" width="45" height="45"
                                                    class="rounded-circle border">
                                            </td>
                                            <td>{{ $city->user_name }}</td>
                                            <td>{{ $city->email }}</td>
                                            <td>{{ ucfirst($city->role) }}</td>
                                            <td>
                                                <form action="{{ route('student.toggle', $city->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    @if($city->is_active)
                                                        <button class="btn btn-sm btn-success w-100">Active</button>
                                                    @else
                                                        <button class="btn btn-sm btn-secondary w-100">Inactive</button>
                                                    @endif
                                                </form>
                                            </td>
                                            <td>
                                                <a href="{{ route('student.show', $city->id) }}" class="btn btn-sm btn-info">
            <i class="fa fa-eye"></i>
        </a>
                                                <a href="{{ route('student.edit', $city->id) }}" class="btn btn-sm btn-warning">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <form action="{{ route('student.destroy', $city->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endif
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
        $(document).ready(function() {
            $('#basic-datatables').DataTable();
        });
    </script>
    @endpush
    @endsection
