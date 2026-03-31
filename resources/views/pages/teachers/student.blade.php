<h2>Students of {{ $subject->name }}</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Image</th>
</tr>

@foreach($students as $row)
<tr>
<td>{{ $row->student->id }}</td>
<td>{{ $row->student->name }}</td>
<td>{{ $row->student->email }}</td>
<td>
@if($row->student->img)
<img src="{{ asset('storage/'.$row->student->img) }}" width="40">
@else
No Image
@endif
</td>
</tr>
@endforeach

</table>
