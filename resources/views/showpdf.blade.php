@extends('layoute')

@section('content1')
<div class="container mt-5">
    <h1>Uploaded PDFs</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($pdf->isEmpty())
        <div class="p-3">
            <p class="text-muted mb-0">No uploaded PDFs found.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student1</th>
                        <th>Course</th>
                        <th>Subject</th>
                        <th>Section</th>
                        <th>Session</th>
                        <th>PDF</th>
                        <th>Uploaded At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pdf as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user ? $item->user->name ?? $item->user->user_name : 'N/A' }}</td>
                            <td>{{ $item->course ? $item->course->name : 'N/A' }}</td>
                            <td>{{ $item->subject ? $item->subject->name : 'N/A' }}</td>
                            <td>{{ $item->section ? $item->section->tital : 'N/A' }}</td>
                            <td>{{ $item->session ? $item->session->titel : 'N/A' }}</td>
                            <td>
                                @if($item->pdf)
                                    <a href="{{ asset('storage/'.$item->pdf) }}" target="_blank">
                                        <img src="{{ asset('assets/img/pdf-icon.png') }}" alt="PDF" width="40">
                                    </a>
                                @else
                                    <span class="text-muted">No PDF</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
