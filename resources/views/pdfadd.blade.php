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
        <h2 class="mb-4">Upload PDF File</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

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

            <div class="mb-3">
                <label class="form-label">Course ID</label>
                <input type="number" name="course_id" class="form-control" placeholder="Enter Course ID" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Select PDF File</label>
                <input type="file" name="pdf" class="form-control" accept="application/pdf" required>
            </div>

            <button type="submit" class="btn btn-primary">Upload PDF</button>
        </form>

    </div>

</div>

</body>
</html>
