@extends('layoute')

@section('content1')
@viteReactRefresh
<br>
<div class="container mt-5" id="react-app">
    <h1>Sections for Subject: {{ $subject->name }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">section</h4>

             <div class="d-flex align-items-center">
                <form action="{{ route('section.index',$subject->id) }}" method="GET" class="d-flex me-2">
                    <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm me-2" placeholder="Search by section" style="width: 200px;">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fa fa-search"></i>
                    </button>
                </form>

            <a href="{{ route('section.create',$subject->id) }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Add Section
                </a>
            </div>
        </div>
    @if($subject->sections->isEmpty())
        <p>No sections found for this subject.</p>
    @else
                <div class="table-responsive">
                <table id="basic-datatables" class="display table table-striped table-hover">
         <thead>
            <tr>
                <th>#</th>
                <th>Section Title</th>
                <th>Subject Name</th>

                <th>Sessions</th>
                 <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subject->sections as $city)
                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $city->tital }}</td>
                    <td>{{ $subject->name }}</td>
                                         {{-- <td>
                        <a href="{{ route('section.edit', $city->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('section.destroy', $city->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td> --}}
                                        <td>
                         <a href="{{ route('session.index', ['section_id' => $city->id]) }}" class="btn btn-sm btn-info">View Sessions</a>
                    </td>
                    <td>
                                                    <a href="{{ route('section.edit', $city->id) }}"
                                                        class="btn btn-sm btn-warning">
                                                            <i class="fa fa-edit"></i>
                                                        </a>

                                                <form action="{{ route('section.destroy', $city->id) }}"
                                                      method="POST"
                                                      class="d-inline-block"
                                                      onsubmit="return confirm('Are you sure?')">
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

    @endif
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
