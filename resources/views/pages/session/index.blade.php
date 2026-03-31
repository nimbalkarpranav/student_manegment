@extends('layoute')

@section('content1')
@viteReactRefresh

<div class="container mt-5" id="react-app">
    <h1>Sessions List</h1>

     @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Sessions</h4>
<a href="{{ route('session.create', ['section_id' => request()->get('section_id')]) }}" class="btn btn-primary">
    <i class="fa fa-plus"></i> Add Session
</a>

        </div>

        @if($sessions->isEmpty())
            <div class="p-3">
                <p class="text-muted mb-0">No sessions found.</p>
            </div>
        @else
            <div class="table-responsive">
                <table id="basic-datatables" class="display table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Session Title</th>
                            <th>Video</th>
                            <th>PDF</th>
                            <th>Task</th>
                            <th>Exam</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sessions as $session)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $session->titel }}</td>

                                 <td>
                                    @if($session->video)
                                        <a href="{{ $session->video }}" target="_blank" class="text-primary">
                                            View Video
                                        </a>
                                    @else
                                        <span class="text-muted">No Video</span>
                                    @endif
                                </td>

                                 <td>
                                    @if($session->pdf)
                                        <a href="{{ asset('storage/' . $session->pdf) }}" target="_blank">
                                            <img src="{{ asset('assets/img/pdf-icon.png') }}" alt="PDF" width="40">
                                        </a>
                                    @else
                                        <span class="text-muted">No PDF</span>
                                    @endif
                                </td>

                                 <td>
                                    @if($session->task)
                                        <a href="{{ asset('storage/' . $session->task) }}" target="_blank">
                                            <img src="{{ asset('assets/img/task.png') }}" alt="Task" width="40">
                                        </a>
                                    @else
                                        <span class="text-muted">No Task</span>
                                    @endif
                                </td>

                                 <td>
                                    @if($session->exam)
                                        <a href="{{ asset('storage/' . $session->exam) }}" target="_blank">
                                            <img src="{{ asset('assets/img/exam.png') }}" alt="Exam" width="40">
                                        </a>
                                    @else
                                        <span class="text-muted">No Exam</span>
                                    @endif
                                </td>

                                 <td>
                                    <a href="{{ route('session.edit', $session->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('session.destroy', $session->id) }}"
                                          method="POST"
                                          class="d-inline-block"
                                          onsubmit="return confirm('Are you sure you want to delete this session?')">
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
@endsection
