@extends('layoute')

@section('content1')
@viteReactRefresh
<br><br>
<div class="page-inner">
    <div class="page-header">
        {{-- You can add breadcrumb or page title here --}}

    </div>

    <div class="row">
        <div class="col-md-12">
            {{-- Success Alert --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade  show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">
                        Subject List
                     </h4>
                    <a href="{{ route('subject.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Add Subject
                    </a>
                </div>

                <div class="card-body">
                    @if($subjects->isEmpty())
                        <p class="text-center text-muted mt-3">No subjects found.</p>
                    @else
<div class="table-responsive">
    <table id="add-row" class="display table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Subject Name</th>
                                 <th>Section</th>

                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subjects as $city)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($city->img)
                            <img src="{{ asset('storage/' . $city->img) }}"
                                 alt="Subject" width="45" height="45"
                                 class="rounded-circle">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </td>
                    <td>{{ $city->name }}</td>

                                        <td>
                        <a href="{{ route('section.index', $city->id) }}"
                           class="btn btn-sm btn-info">
                            <i class="fa fa-list"></i> Sections
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('subject.edit', $city->id) }}"
                           class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i>
                        </a>
                        <form action="{{ route('subject.destroy', $city->id) }}"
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
</div>

                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
