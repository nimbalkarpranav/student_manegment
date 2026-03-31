@extends('layoute')

@section('content1')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white">
                    <h4>➕ Add New Lesson</h4>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('lessons.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label>Lesson Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Lesson Type</label>
                            <select name="lesson_type" id="lesson_type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="video">Video</option>
                                <option value="pdf">PDF</option>
                                <option value="exam">Exam</option>
                                <option value="task">Task</option>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Course</label>
                                <select name="course_id" id="course" class="form-select" required>
                                    <option value="">Select Course</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>Subject</label>
                                <select name="subject_id" id="subject" class="form-select" required>
                                    <option value="">Select Subject</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>Section</label>
                                <select name="section_id" id="section" class="form-select" required>
                                    <option value="">Select Section</option>
                                </select>
                            </div>
                        </div>

                        <!-- Video -->
                        <div id="videoFields" style="display:none;">
                            <div class="mb-3">
                                <label>Video URL</label>
                                <input type="text" name="video_url" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Upload Video</label>
                                <input type="file" name="video_file" class="form-control" accept="video/*">
                            </div>
                        </div>

                        <!-- PDF -->
                        <div id="pdfFields" style="display:none;">
                            <div class="mb-3">
                                <label>Upload PDF</label>
                                <input type="file" name="pdf_file" class="form-control" accept="application/pdf">
                            </div>
                        </div>

                        <!-- Exam -->
                        <div id="examFields" style="display:none;">
                            <div class="mb-3">
                                <label>Upload Exam</label>
                                <input type="file" name="exam_file" class="form-control">
                            </div>
                        </div>

                        <!-- Task -->
                        <div id="taskFields" style="display:none;">
                            <div class="mb-3">
                                <label>Task Details</label>
                                <textarea name="task_details" class="form-control" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Duration (minutes)</label>
                            <input type="number" name="duration" class="form-control">
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_free" value="1" class="form-check-input">
                            <label class="form-check-label">Free Preview</label>
                        </div>

                        <button class="btn btn-success">Save Lesson</button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){

    // Show fields based on lesson type
    $('#lesson_type').change(function(){
        let type = $(this).val();
        $('#videoFields,#pdfFields,#examFields,#taskFields').hide();
        if(type=='video') $('#videoFields').show();
        if(type=='pdf') $('#pdfFields').show();
        if(type=='exam') $('#examFields').show();
        if(type=='task') $('#taskFields').show();
    });

    // Course → Subject
    $('#course').change(function(){
        let id = $(this).val();
        $('#subject').html('<option value="">Loading...</option>');
        $('#section').html('<option value="">Select Section</option>');
        if(id){
            $.get('/get-subjects/'+id, function(data){
                let opt='<option value="">Select Subject</option>';
                data.forEach(s => opt+=`<option value="${s.id}">${s.name}</option>`);
                $('#subject').html(opt);
            });
        }
    });

    // Subject → Section
    $('#subject').change(function(){
        let id = $(this).val();
        $('#section').html('<option value="">Loading...</option>');
        if(id){
            $.get('/get-sections/'+id, function(data){
                let opt='<option value="">Select Section</option>';
                data.forEach(s => opt+=`<option value="${s.id}">${s.tital}</option>`);
                $('#section').html(opt);
            });
        }
    });

});
</script>
@endsection
