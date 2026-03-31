@extends('layoute')

@section('content1')

<div class="page-inner mt-5">
<div class="container">
    <h2>Live Exams</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Exam Title</th>
                <th>Duration (min)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($exams as $exam)
            <tr>
                <td>{{ $exam->id }}</td>
                <td>{{ $exam->title }}</td>
                <td>{{ $exam->duration_minutes }}</td>
                <td>
                    @if($exam->start_time && now()->between($exam->start_time, $exam->end_time))
                        <span class="badge bg-success">Live</span>
                    @elseif($exam->start_time && now()->gt($exam->end_time))
                        <span class="badge bg-secondary">Ended</span>
                    @else
                        <span class="badge bg-warning">Scheduled</span>
                    @endif
                </td>
                 <td>
    @if($exam->start_time && now()->between($exam->start_time, $exam->end_time))
        {{-- Exam is Live → Show Stop Button --}}
        <form action="{{ route('admin.exams.live.stop') }}" method="POST">
            @csrf
            <input type="hidden" name="exam_id" value="{{ $exam->id }}">
            <button type="submit" class="btn btn-danger btn-sm">
                Stop Live Exam
            </button>
        </form>

    @else
        {{-- Exam not live → Show Start Form --}}
        <form action="{{ route('admin.exams.live.start') }}" method="POST">
            @csrf
            <input type="hidden" name="exam_id" value="{{ $exam->id }}">
            <input type="number" name="duration"
                   value="{{ $exam->duration_minutes }}"
                   min="1"
                   class="form-control mb-2"
                   style="width:80px;">
            <button type="submit" class="btn btn-primary btn-sm">
                Start Live Exam
            </button>
        </form>
    @endif
</td>


            </tr>
            @endforeach
        </tbody>
    </table>
</div></div>
@endsection
