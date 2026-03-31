<!DOCTYPE html>
<html>
<head>
    <title>Upload PDF</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">
        <h2 class="mb-4">Upload PDF</h2>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Messages --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/upload-pdf" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Course ID -->
            <div class="mb-3">
                <label class="form-label">Course ID</label>
                <input type="number" name="course_id" class="form-control" placeholder="Enter Course ID" required>
            </div>

            <!-- Section ID -->
            <div class="mb-3">
                <label class="form-label">Section ID</label>
                <input type="number" name="section_id" class="form-control" placeholder="Enter Section ID" required>
            </div>

            <!-- Subject ID -->
            <div class="mb-3">
                <label class="form-label">Subject ID</label>
                <input type="number" name="subject_id" class="form-control" placeholder="Enter Subject ID" required>
            </div>

            <!-- Session ID -->
            <div class="mb-3">
                <label class="form-label">Session ID</label>
                <input type="number" name="session_id" class="form-control" placeholder="Enter Session ID" required>
            </div>

            <!-- PDF File -->
            <div class="mb-3">
                <label class="form-label">Select PDF File</label>
                <input type="file" name="pdf" class="form-control" accept="application/pdf" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Upload PDF</button>
        </form>

    </div>

</div>

</body>
</html>
