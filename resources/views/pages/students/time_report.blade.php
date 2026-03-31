@extends('layoute')

@section('content1')
<br>

<div class="page-inner mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="card-title">Student Time Spent Report</h4>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Email</th>
                            <th>Total Time Spent</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($students as $s)
                            <tr>
                                <td>{{ $s->id }}</td>

                                <td>
                                    <strong>{{ $s->user_name }}</strong>
                                </td>

                                <td>{{ $s->email }}</td>

                                <td>
                                    @php
                                        $seconds = $s->total_seconds ?? 0;
                                        $minutes = round($seconds / 60);
                                    @endphp

                                    <span class="badge bg-success p-2">
                                        {{ $minutes }} min
                                    </span>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
