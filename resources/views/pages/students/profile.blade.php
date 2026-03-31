@extends('Student_dashabord.index')
@section('content1')

<div class="container mt-5">
    <h1>Student profile </h1>
    <div class="card border-light shadow-sm">
        <div class="card-body text-center">
            <h2 class="card-title mb-4 text-primary">{{ Auth::user()->user_name }}</h2>

<div class="list-group-item d-flex justify-content-between align-items-center">
    <strong>Profile Image:</strong>
    @if(Auth::user()->img)
        <img src="{{ asset('storage/' . Auth::user()->img) }}"
             alt="Profile"
             class="rounded-circle"
             width="60" height="60">
    @else
        <span>No Image</span>
    @endif
</div>

            <div class="list-group">
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <strong>Email:</strong>
                    <span>{{ Auth::user()->email }}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <strong>name:</strong>
                    <span>{{ Auth::user()->user_name }}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <strong>Role:</strong>
                    <span>{{ Auth::user()->role }}</span>
                </div>
                 <a href="{{ route('auth.edit',  Auth::user()->id ) }}" class="btn btn-sm btn-warning">Edit</a>


            </div>
        </div>
    </div>
</div>

@endsection
