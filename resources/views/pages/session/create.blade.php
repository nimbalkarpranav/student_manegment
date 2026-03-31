@extends('layoute')

@section('content1')
<br><br>
<div class="page-inner mt-4">
    <div class="row justify-content-center">
        <div class="col-md-15">
            <div class="card shadow">


                                    <div class="card-header  d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Add session</h4>
                    <a href="{{ route('subject.index') }}" class="btn btn-primary  ">
                        <i class="fa fa-arrow-left me-1"></i> session List
                    </a>
                </div>
                <div class="card-body">
                     @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                     <form action="{{ route('session.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
 <div class="row">
    <div class="mb-3">
        <label for="section_id" class="form-label">Select Section</label>
        <select name="section_id" id="section_id" class="form-control" required>
            <option value="">-- Select Section --</option>
            @foreach($sections as $section)
                <option value="{{ $section->id }}"
                    {{ $section_id == $section->id ? 'selected' : '' }}>
                    {{ $section->tital }}
                </option>
            @endforeach
        </select>
    </div>

                        @if(isset($section_id))
                            <input type="hidden" name="section_id" value="{{ $section_id }}">
                        @endif


                         <div class="col-md-6 mb-3">
                            <label for="titel" class="form-label">Title</label>
                            <input type="text" name="titel" id="titel" class="form-control" placeholder="Enter session title" required>
                        </div>

                         <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select name="type" id="type" class="form-control" required>
                                <option value="">-- Select Type --</option>
                                <option value="video">Video</option>
                                <option value="pdf">PDF</option>
                                <option value="Task">Task</option>
                                <option value="Exam">Exam</option>


                            </select>
                        </div>




                         <div class="col-md-6 mb-3" id="videoDiv" style="display: none;">
                            <label for="video" class="form-label">Video</label>
                            <input type="url" name="video" id="video" class="form-control">
                        </div>

                         <div class="col-md-6 mb-3" id="pdfDiv" style="display: none;">
                            <label for="pdf" class="form-label">PDF</label>
                            <input type="file" name="pdf" id="pdf" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3" id="TaskDiv" style="display: none;">
                            <label for="Task" class="form-label">Task</label>
                            <input type="file" name="task" id="Task" class="form-control">
                        </div>
           <div class="col-md-6 mb-3" id="ExamDiv" style="display: none;">
    <label for="exam_id" class="form-label">Select Exam</label>
    <select name="exam_id" id="exam_id" class="form-control">
        <option value="">-- Select Exam --</option>
        @foreach($exams as $exam)
            <option value="{{ $exam->id }}">{{ $exam->title }}</option>
        @endforeach
    </select>
</div>


                         {{-- <div class="col-md-6 mb-3">
                            <label for="task" class="form-label">Task</label>
                            <input type="text" name="task" id="Task" class="form-control" placeholder="Enter task" required>
                        </div> --}}

                         {{-- <div class="col-md-6 mb-3">
                            <label for="exam" class="form-label">Exam</label>
                            <input type="text" name="exam" id="exam" class="form-control" placeholder="Enter exam" required>
                        </div> --}}

                         <div class="d-flex justify-content-end">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">
                                <i class="fa fa-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save"></i> Save
                            </button>
                        </div>
 </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

 <script>
    const typeSelect = document.getElementById('type');
    const videoDiv = document.getElementById('videoDiv');
    const pdfDiv = document.getElementById('pdfDiv');
    const TaskDiv = document.getElementById('TaskDiv');
    const ExamDiv = document.getElementById('ExamDiv');



    typeSelect.addEventListener('change', function() {
        if (this.value === 'video') {
            videoDiv.style.display = 'block';
            pdfDiv.style.display = 'none';
            TaskDiv.style.display = 'none';
            ExamDiv.style.display='none';
        } else if (this.value === 'pdf') {
            videoDiv.style.display = 'none';
            pdfDiv.style.display = 'block';
            TaskDiv.style.display = 'none';
            ExamDiv.style.display='none';
        }
        else if (this.value === 'Task') {
            TaskDiv.style.display = 'block';
            ExamDiv.style.display='none';
            videoDiv.style.display = 'none';
            pdfDiv.style.display = 'none';

        } else if(this.value ==='Exam'){
            videoDiv.style.display = 'none';
            pdfDiv.style.display = 'none';
            TaskDiv.style.display = 'none';
            ExamDiv.style.display='block';

        }

        else {
            videoDiv.style.display = 'none';
            pdfDiv.style.display = 'none';
            videoDiv.style.display = 'none';
            pdfDiv.style.display = 'none';
        }
    });
</script>
@endsection
