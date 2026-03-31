@extends('layoute')

@section('content1')


<br>
<br>
<br>
<h3>Assign Subjects to {{ $teacher->name }}</h3>

<form method="POST">
@csrf
@foreach($subjects as $subject)
    <label>
        <input type="checkbox" name="subject_ids[]"
        value="{{ $subject->id }}"
        {{ $teacher->subjects->contains($subject->id) ? 'checked' : '' }}>
        {{ $subject->name }}
    </label><br>
@endforeach

<button type="submit">Save</button>
</form>


@endsection
