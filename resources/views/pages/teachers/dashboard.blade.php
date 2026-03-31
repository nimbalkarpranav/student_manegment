<h2>My Subjects</h2>

@foreach($subjects as $subject)

<div style="border:1px solid #ddd;padding:15px;margin-bottom:10px">

    <h3>{{ $subject->name }}</h3>

    <p>Course: {{ $subject->course->title ?? '-' }}</p>

    <a href="{{ route('teacher.subject.students',$subject->id) }}">
        View Students
    </a>

</div>

@endforeach
