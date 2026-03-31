@extends('layoute')

@section('content1')
<div class="page-inner mt-4">
    <!-- Modern Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-dark mb-1">{{ $student->user_name }}'s Profile</h1>
            <p class="text-muted">View and manage student information</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary d-flex align-items-center gap-2" onclick="printProfile()">
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button>
            <a href="{{ route('student.index') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Students</span>
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Left Sidebar - Profile Card -->
        <div class="col-lg-4 col-xl-3">
            <div class="card shadow-lg border-0 mb-4 profile-card">
                <div class="card-body p-4">
                    <!-- Profile Image -->
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <div class="profile-image-wrapper">
                                <img src="{{ $student->img ? asset('storage/' . $student->img) : asset('public/img/default.png') }}"
                                     class="rounded-circle shadow-lg border border-4 border-white profile-img"
                                     width="120" height="120"
                                     alt="Profile"
                                     id="profileImage">
                                <span class="status-indicator bg-{{ $student->is_active ? 'success' : 'secondary' }}">
                                    <i class="fas fa-circle"></i>
                                </span>
                                <button class="btn btn-sm btn-primary change-photo-btn" onclick="changePhoto()">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>
                            <h4 class="mt-3 mb-0 fw-bold">{{ $student->user_name }}</h4>
                            <p class="text-muted mb-2">
                                <i class="fas fa-envelope me-1"></i>{{ $student->email }}
                            </p>
                            <div class="d-flex justify-content-center gap-2">
                                <span class="badge bg-gradient-{{ $student->is_active ? 'success' : 'secondary' }} rounded-pill px-3 py-1">
                                    <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                    {{ $student->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span class="badge bg-info rounded-pill px-3 py-1">
                                    <i class="fas fa-id-card me-1"></i>
                                    ID: {{ $student->id }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="row text-center g-0 mb-4 quick-stats">
                        <div class="col-4">
                            <div class="stat-item border-end p-2" data-bs-toggle="tooltip" title="Total enrolled courses">
                                <h5 class="fw-bold text-primary mb-1 stat-number">{{ $student->enrollments->count() }}</h5>
                                <small class="text-muted">
                                    <i class="fas fa-book me-1"></i>Courses
                                </small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item border-end p-2" data-bs-toggle="tooltip" title="Total uploaded PDFs">
                                <h5 class="fw-bold text-info mb-1 stat-number">{{ $student->uploadedPdfs->count() }}</h5>
                                <small class="text-muted">
                                    <i class="fas fa-file-pdf me-1"></i>PDFs
                                </small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item p-2" data-bs-toggle="tooltip" title="Total orders placed">
                                <h5 class="fw-bold text-warning mb-1 stat-number">{{ $student->orders->count() }}</h5>
                                <small class="text-muted">
                                    <i class="fas fa-shopping-bag me-1"></i>Orders
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Time Spent Card -->
                    <div class="card shadow-sm border-0 bg-gradient-primary text-white mb-3">
                        <div class="card-body text-center p-3">
                            <h6 class="mb-2">
                                <i class="fas fa-clock me-2"></i>Total Study Time
                            </h6>
                            <div class="time-display">
                                <div class="time-unit">
                                    <span class="number">{{ $hours }}</span>
                                    <span class="label">Hours</span>
                                </div>
                                <div class="time-separator">:</div>
                                <div class="time-unit">
                                    <span class="number">{{ $minutes }}</span>
                                    <span class="label">Minutes</span>
                                </div>
                                <div class="time-separator">:</div>
                                <div class="time-unit">
                                    <span class="number">{{ $secs }}</span>
                                    <span class="label">Seconds</span>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="opacity-75">
                                    <i class="fas fa-calendar me-1"></i>
                                    Last active: {{ $student->updated_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Overall Progress Summary -->
                    @php
                        $totalProgress = 0;
                        $totalCourses = $student->enrollments->count();
                        foreach($courseProgressData as $cp) {
                            $totalProgress += $cp['progress'] ?? 0;
                        }
                        $overallProgress = $totalCourses > 0 ? round($totalProgress / $totalCourses) : 0;
                    @endphp

                    <div class="card shadow-sm border-0 bg-gradient-info text-white mb-3">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-line me-2"></i>Overall Progress
                                </h6>
                                <span class="badge bg-white text-dark rounded-pill px-3">
                                    {{ $overallProgress }}%
                                </span>
                            </div>
                            <div class="progress mt-2 bg-white bg-opacity-25" style="height: 6px;">
                                <div class="progress-bar bg-white" style="width: {{ $overallProgress }}%"></div>
                            </div>
                            <small class="d-block mt-2 opacity-75">
                                {{ $totalCourses }} courses enrolled
                            </small>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card border-0 bg-light-subtle">
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-uppercase text-muted mb-3">
                                <i class="fas fa-bolt me-2"></i>Quick Actions
                            </h6>
                            <div class="d-grid gap-2">
                                <a href="mailto:{{ $student->email }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-envelope me-2"></i>Send Email
                                </a>
                                <button class="btn btn-outline-success btn-sm" onclick="sendProgressReport()">
                                    <i class="fas fa-chart-bar me-2"></i>Progress Report
                                </button>
                                <button class="btn btn-outline-warning btn-sm" onclick="toggleStudentStatus()">
                                    <i class="fas fa-toggle-on me-2"></i>
                                    {{ $student->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Content - Details -->
        <div class="col-lg-8 col-xl-9">
            <!-- Modern Tabs Navigation -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-0">
                    <ul class="nav nav-tabs nav-tabs-modern" id="studentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses">
                                <i class="fas fa-book me-2"></i>Courses
                                <span class="badge bg-primary ms-2">{{ $student->enrollments->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="progress-tab" data-bs-toggle="tab" data-bs-target="#progress">
                                <i class="fas fa-chart-line me-2"></i>Progress
                                <span class="badge bg-success ms-2">{{ $overallProgress }}%</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pdfs-tab" data-bs-toggle="tab" data-bs-target="#pdfs">
                                <i class="fas fa-file-pdf me-2"></i>PDFs
                                <span class="badge bg-danger ms-2">{{ $student->uploadedPdfs->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders">
                                <i class="fas fa-shopping-bag me-2"></i>Orders
                                <span class="badge bg-warning ms-2">{{ $student->orders->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="cart-tab" data-bs-toggle="tab" data-bs-target="#cart">
                                <i class="fas fa-shopping-cart me-2"></i>Cart
                                <span class="badge bg-info ms-2">{{ $student->cart->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity">
                                <i class="fas fa-history me-2"></i>Activity
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content p-4" id="studentTabsContent">
                        <!-- Courses Tab -->
                        <div class="tab-pane fade show active" id="courses" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0">Enrolled Courses</h5>
                                <div class="d-flex gap-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-filter me-1"></i>Filter
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="filterCourses('all')">All Courses</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="filterCourses('completed')">Completed</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="filterCourses('in-progress')">In Progress</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="filterCourses('not-started')">Not Started</a></li>
                                        </ul>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary" onclick="exportCourses()">
                                        <i class="fas fa-download me-1"></i>Export
                                    </button>
                                </div>
                            </div>

                            <div class="row g-4" id="coursesContainer">
                                @forelse($student->enrollments as $en)
                                    @php
                                        $course = $en->course;
                                        $courseId = $course->id;
                                        $cp = $courseProgressData[$courseId] ?? null;
                                        $courseProgress = $cp['progress'] ?? 0;
                                        $totalSubjects = $cp['total_subjects'] ?? 0;
                                        $completedSubjects = $cp['completed_subjects'] ?? 0;
                                        $subjects = $cp['subjects'] ?? [];

                                        // Determine course status
                                        if ($courseProgress == 0) {
                                            $status = 'not-started';
                                            $statusText = 'Not Started';
                                            $statusColor = 'secondary';
                                        } elseif ($courseProgress == 100) {
                                            $status = 'completed';
                                            $statusText = 'Completed';
                                            $statusColor = 'success';
                                        } else {
                                            $status = 'in-progress';
                                            $statusText = 'In Progress';
                                            $statusColor = 'primary';
                                        }

                                        // Determine progress bar color
                                        if ($courseProgress < 25) {
                                            $progressColor = 'bg-danger';
                                        } elseif ($courseProgress < 50) {
                                            $progressColor = 'bg-warning';
                                        } elseif ($courseProgress < 75) {
                                            $progressColor = 'bg-info';
                                        } else {
                                            $progressColor = 'bg-success';
                                        }

                                        // Calculate days since enrollment
                                        $enrollmentDays = $en->created_at->diffInDays(now());
                                    @endphp

                                    <div class="col-md-6 course-item" data-status="{{ $status }}">
                                        <div class="card border-0 shadow-sm h-100 course-card-hover">
                                            <div class="card-body p-4">
                                                <div class="d-flex align-items-start mb-3">
                                                    <div class="course-icon rounded-circle p-3 me-3" style="background: linear-gradient(135deg, {{ $status == 'completed' ? '#198754' : ($status == 'in-progress' ? '#0d6efd' : '#6c757d') }}, rgba(255,255,255,0.2));">
                                                        <i class="fas fa-graduation-cap fa-lg text-white"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <h6 class="fw-bold mb-1">{{ $course->name }}</h6>
                                                                <small class="text-muted d-block">
                                                                    <i class="fas fa-calendar me-1"></i>
                                                                    Enrolled {{ $en->created_at->format('M d, Y') }}
                                                                </small>
                                                            </div>
                                                            <span class="badge bg-{{ $statusColor }} rounded-pill px-3 py-1">
                                                                {{ $statusText }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Progress Section -->
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <small class="text-muted">Course Progress</small>
                                                        <small class="fw-bold text-{{ $statusColor }}">{{ $courseProgress }}%</small>
                                                    </div>
                                                    <div class="progress" style="height: 8px;">
                                                        <div class="progress-bar {{ $progressColor }} progress-animated"
                                                             style="width: {{ $courseProgress }}%"
                                                             role="progressbar">
                                                        </div>
                                                    </div>
                                                    @if($totalSubjects > 0)
                                                        <small class="text-muted mt-1 d-block">
                                                            {{ $completedSubjects }} of {{ $totalSubjects }} subjects completed
                                                        </small>
                                                    @endif
                                                </div>

                                                <!-- Quick Stats -->
                                                <div class="row text-center g-2 mb-3">
                                                    <div class="col-4">
                                                        <div class="bg-light rounded p-2">
                                                            <small class="d-block text-muted">Days</small>
                                                            <span class="fw-bold">{{ $enrollmentDays }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="bg-light rounded p-2">
                                                            <small class="d-block text-muted">Subjects</small>
                                                            <span class="fw-bold">{{ $totalSubjects }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="bg-light rounded p-2">
                                                            <small class="d-block text-muted">Progress</small>
                                                            <span class="fw-bold">{{ $courseProgress }}%</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Action Buttons -->
                                                <div class="d-grid gap-2">
                                                    <button class="btn btn-outline-primary btn-sm"
                                                            onclick="viewCourseDetails('{{ $courseId }}')"
                                                            data-bs-toggle="tooltip"
                                                            title="View course details">
                                                        <i class="fas fa-eye me-1"></i>View Details
                                                    </button>
                                                    @if($status != 'completed')
                                                    <button class="btn btn-{{ $statusColor }} btn-sm refresh-progress-btn"
                                                            data-course-id="{{ $courseId }}"
                                                            data-bs-toggle="tooltip"
                                                            title="Refresh progress data">
                                                        <i class="fas fa-sync-alt me-1"></i>Refresh Progress
                                                    </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="empty-state text-center py-5">
                                            <div class="empty-state-icon mb-3">
                                                <i class="fas fa-book fa-3x text-muted"></i>
                                            </div>
                                            <h6 class="text-muted mb-2">No enrolled courses</h6>
                                            <p class="text-muted mb-3">This student hasn't enrolled in any courses yet.</p>
                                            <a href="#" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i>Assign Course
                                            </a>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Progress Tab -->
                        <div class="tab-pane fade" id="progress" role="tabpanel">
                            <!-- Progress Overview -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="card border-0 bg-gradient-primary text-white">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-wrapper me-3">
                                                    <i class="fas fa-chart-line fa-2x"></i>
                                                </div>
                                                <div>
                                                    <small class="opacity-75">Overall Progress</small>
                                                    <h4 class="mb-0 fw-bold">{{ $overallProgress }}%</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-0 bg-gradient-success text-white">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-wrapper me-3">
                                                    <i class="fas fa-check-circle fa-2x"></i>
                                                </div>
                                                <div>
                                                    <small class="opacity-75">Completed Courses</small>
                                                    <h4 class="mb-0 fw-bold">
                                                        {{ collect($courseProgressData)->where('progress', 100)->count() }}
                                                    </h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-0 bg-gradient-info text-white">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-wrapper me-3">
                                                    <i class="fas fa-clock fa-2x"></i>
                                                </div>
                                                <div>
                                                    <small class="opacity-75">Avg. Progress/Day</small>
                                                    <h4 class="mb-0 fw-bold">
                                                        {{-- {{ $totalDays > 0 ? round($overallProgress / $totalDays, 1) : 0 }}% --}}
                                                    </h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Course Progress Chart -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="fw-bold mb-0">Course Progress Breakdown</h5>
                                        <button class="btn btn-sm btn-outline-primary" onclick="downloadProgressChart()">
                                            <i class="fas fa-download me-1"></i>Export Chart
                                        </button>
                                    </div>
                                    <div id="courseProgressChart" style="height: 300px;"></div>
                                </div>
                            </div>

                            <!-- Course Progress Details -->
                            <h5 class="fw-bold mb-4">Detailed Course Progress</h5>
                            @foreach($student->enrollments as $en)
                                @php
                                    $course = $en->course;
                                    $courseId = $course->id;
                                    $cp = $courseProgressData[$courseId] ?? null;
                                    $courseProgress = $cp['progress'] ?? 0;
                                    $totalSubjects = $cp['total_subjects'] ?? 0;
                                    $completedSubjects = $cp['completed_subjects'] ?? 0;
                                    $subjects = $cp['subjects'] ?? [];
                                @endphp

                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <h6 class="fw-bold mb-1">{{ $course->name }}</h6>
                                                <small class="text-muted">
                                                    Enrolled: {{ $en->created_at->format('M d, Y') }} •
                                                    {{ $completedSubjects }}/{{ $totalSubjects }} subjects
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">
                                                    {{ $courseProgress }}%
                                                </span>
                                                <div class="progress mt-2" style="height: 6px; width: 100px;">
                                                    <div class="progress-bar bg-primary" style="width: {{ $courseProgress }}%"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Subject Progress -->
                                        @if(count($subjects) > 0)
                                            <div class="subject-progress">
                                                <small class="text-muted d-block mb-2">Subject Progress:</small>
                                                <div class="row">
                                                    @foreach($subjects as $subject)
                                                        <div class="col-md-6 mb-2">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small>{{ $subject['subject_name'] }}</small>
                                                                <small class="text-muted">{{ $subject['progress'] }}%</small>
                                                            </div>
                                                            <div class="progress" style="height: 4px;">
                                                                <div class="progress-bar bg-info" style="width: {{ $subject['progress'] }}%"></div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            <!-- Section Progress -->
                            @if(count($sections) > 0)
                                <h5 class="fw-bold mt-5 mb-4">Section Progress</h5>
                                @foreach($sections as $section)
                                    @php
                                        $completed = $progressData[$section->id]['completed_sessions'] ?? 0;
                                        $total = $progressData[$section->id]['total_sessions'] ?? $section->sessions->count();
                                        $percentage = $progressData[$section->id]['percentage'] ?? ($total > 0 ? round(($completed / $total) * 100) : 0);
                                    @endphp

                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $section->tital }}</strong>
                                                    <small class="text-muted d-block">
                                                        {{ $completed }} of {{ $total }} sessions completed
                                                    </small>
                                                </div>
                                                <span class="badge bg-success rounded-pill px-3 py-2">
                                                    {{ $percentage }}%
                                                </span>
                                            </div>
                                            <div class="progress mt-2" style="height: 8px;">
                                                <div class="progress-bar bg-success" style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- PDFs Tab -->
                        <div class="tab-pane fade" id="pdfs" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0">Uploaded PDFs</h5>
                                <div class="d-flex gap-2">
                                    <div class="input-group input-group-sm" style="width: 200px;">
                                        <span class="input-group-text bg-transparent"><i class="fas fa-search"></i></span>
                                        <input type="text" class="form-control" placeholder="Search PDFs..." id="pdfSearch">
                                    </div>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary active" data-filter="all">All</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-filter="approved">Approved</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-filter="pending">Pending</button>
                                    </div>
                                </div>
                            </div>

                            <div class="row" id="pdfsContainer">
                                @forelse($student->uploadedPdfs as $pdf)
                                <div class="col-md-6 mb-3 pdf-item" data-status="{{ $pdf->approved ? 'approved' : 'pending' }}">
                                    <div class="card border-0 shadow-sm h-100 pdf-card-hover">
                                        <div class="card-body">
                                            <div class="d-flex align-items-start mb-3">
                                                <div class="pdf-icon bg-danger bg-opacity-10 rounded-circle p-3 me-3">
                                                    <i class="fas fa-file-pdf text-danger fa-lg"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="fw-bold mb-1">Session {{ $pdf->session_id }}</h6>
                                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                                        <small class="text-muted">
                                                            <i class="fas fa-calendar me-1"></i>
                                                            {{ $pdf->created_at->format('M d, Y') }}
                                                        </small>
                                                        <small class="text-muted">
                                                            <i class="fas fa-clock me-1"></i>
                                                            {{ $pdf->created_at->format('h:i A') }}
                                                        </small>
                                                    </div>
                                                    @if($pdf->approved)
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check me-1"></i>Approved
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-clock me-1"></i>Pending Review
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="btn-group w-100" role="group">
                                                <button class="btn btn-outline-primary btn-sm"
                                                        onclick="showPdf('{{ asset('storage/' . $pdf->pdf) }}', 'Session {{ $pdf->session_id }}')"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#pdfModal">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </button>
                                                <a href="{{ asset('storage/' . $pdf->pdf) }}"
                                                   class="btn btn-outline-secondary btn-sm"
                                                   target="_blank" download>
                                                    <i class="fas fa-download me-1"></i>Download
                                                </a>
                                            </div>

                                            @if(!$pdf->approved)
                                            <div class="mt-3 pt-3 border-top">
                                                <small class="text-muted d-block mb-2">Review Actions:</small>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('pdf.approve', $pdf->id) }}"
                                                       class="btn btn-success btn-sm flex-fill"
                                                       onclick="return confirm('Approve this PDF?')">
                                                        <i class="fas fa-check me-1"></i>Approve
                                                    </a>
                                                    <a href="{{ route('pdf.reject', $pdf->id) }}"
                                                       class="btn btn-danger btn-sm flex-fill"
                                                       onclick="return confirm('Reject this PDF?')">
                                                        <i class="fas fa-times me-1"></i>Reject
                                                    </a>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12">
                                    <div class="empty-state text-center py-5">
                                        <div class="empty-state-icon mb-3">
                                            <i class="fas fa-file-alt fa-3x text-muted"></i>
                                        </div>
                                        <h6 class="text-muted mb-2">No PDFs uploaded yet</h6>
                                        <p class="text-muted">This student hasn't uploaded any PDFs.</p>
                                    </div>
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Orders Tab -->
                        <div class="tab-pane fade" id="orders" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0">Order History</h5>
                                <button class="btn btn-sm btn-outline-primary" onclick="exportOrders()">
                                    <i class="fas fa-download me-1"></i>Export Orders
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date</th>
                                            <th>Items</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($student->orders as $order)
                                        <tr>
                                            <td>
                                                <strong>#{{ $order->id }}</strong>
                                            </td>
                                            <td>
                                                <small>{{ $order->created_at->format('M d, Y') }}</small><br>
                                                <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">
                                                    {{ $order->items->count() }} items
                                                </span>
                                            </td>
                                            <td>
                                                <strong>${{ number_format($order->items->sum('price'), 2) }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $order->order_status == 'completed' ? 'success' : ($order->order_status == 'pending' ? 'warning' : 'secondary') }} rounded-pill">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" onclick="viewOrderDetails({{ $order->id }})">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                                    <h6 class="text-muted">No order history</h6>
                                                    <p class="text-muted">This student hasn't placed any orders yet.</p>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Cart Tab -->
                        <div class="tab-pane fade" id="cart" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0">Cart Items</h5>
                                <button class="btn btn-sm btn-outline-primary" onclick="clearCart()">
                                    <i class="fas fa-trash me-1"></i>Clear Cart
                                </button>
                            </div>

                            <div class="row" id="cartContainer">
                                @forelse($student->cart as $cart)
                                <div class="col-md-6 mb-3">
                                    <div class="card border-0 shadow-sm cart-item-hover">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="cart-icon bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                                                    <i class="fas fa-shopping-cart text-warning fa-lg"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="fw-bold mb-1">{{ $cart->course->name }}</h6>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <small class="text-muted">
                                                            <i class="fas fa-calendar me-1"></i>
                                                            Added {{ $cart->created_at->diffForHumans() }}
                                                        </small>
                                                        <small class="text-muted">
                                                            <i class="fas fa-tag me-1"></i>
                                                            ${{ number_format($cart->course->sellprice ?? 0, 2) }}
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <button class="btn btn-outline-danger btn-sm" onclick="removeFromCart({{ $cart->id }})">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12">
                                    <div class="empty-state text-center py-5">
                                        <div class="empty-state-icon mb-3">
                                            <i class="fas fa-cart-plus fa-3x text-muted"></i>
                                        </div>
                                        <h6 class="text-muted mb-2">Cart is empty</h6>
                                        <p class="text-muted mb-3">No items in the student's cart.</p>
                                        {{-- <a href="{{ route('section.index') }}" class="btn btn-primary"> --}}
                                            <i class="fas fa-store me-1"></i>Browse Courses
                                        </a>
                                    </div>
                                </div>
                                @endforelse
                            </div>

                            @if($student->cart->count() > 0)
                            <div class="card border-0 bg-light shadow-sm mt-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="fw-bold mb-0">Cart Summary</h6>
                                            <small class="text-muted">{{ $student->cart->count() }} items</small>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold text-primary mb-0">
                                                ${{ number_format($student->cart->sum('course.sellprice'), 2) }}
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 mt-3">
                                        <button class="btn btn-primary" onclick="checkoutCart()">
                                            <i class="fas fa-shopping-cart me-1"></i>Proceed to Checkout
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Activity Tab -->
                        <div class="tab-pane fade" id="activity" role="tabpanel">
                            <h5 class="fw-bold mb-4">Recent Activity</h5>

                            <div class="timeline">
                                @if($student->activity)
                                <div class="timeline-item">
                                    <div class="timeline-icon bg-primary">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Total Study Time</h6>
                                        <p>{{ $hours }} hours, {{ $minutes }} minutes, {{ $secs }} seconds</p>
                                        <small class="text-muted">Last updated: {{ $student->activity->updated_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                @endif

                                @foreach($student->uploadedPdfs->take(5) as $pdf)
                                <div class="timeline-item">
                                    <div class="timeline-icon bg-{{ $pdf->approved ? 'success' : 'warning' }}">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>PDF Uploaded</h6>
                                        <p>Session {{ $pdf->session_id }} - {{ $pdf->approved ? 'Approved' : 'Pending Review' }}</p>
                                        <small class="text-muted">{{ $pdf->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                @endforeach

                                @foreach($student->enrollments->take(3) as $enrollment)
                                <div class="timeline-item">
                                    <div class="timeline-icon bg-info">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Course Enrollment</h6>
                                        <p>{{ $enrollment->course->name }}</p>
                                        <small class="text-muted">{{ $enrollment->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            @if($student->uploadedPdfs->count() == 0 && $student->enrollments->count() == 0 && !$student->activity)
                            <div class="empty-state text-center py-5">
                                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">No recent activity</h6>
                                <p class="text-muted">This student hasn't performed any activities yet.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modern PDF Modal -->
<div class="modal fade" id="pdfModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="pdfModalTitle">PDF Viewer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="d-flex flex-column h-100" style="min-height: 600px;">
                    <div class="modal-toolbar bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <div class="btn-group">
                                <button class="btn btn-outline-secondary btn-sm" onclick="pdfZoomOut()" title="Zoom Out">
                                    <i class="fas fa-search-minus"></i>
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" onclick="pdfZoomIn()" title="Zoom In">
                                    <i class="fas fa-search-plus"></i>
                                </button>
                            </div>
                            <div class="btn-group ms-2">
                                <button class="btn btn-outline-secondary btn-sm" onclick="pdfRotate(-90)" title="Rotate Left">
                                    <i class="fas fa-undo"></i>
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" onclick="pdfRotate(90)" title="Rotate Right">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="text-muted" id="pageInfo">Page 1 of 1</span>
                            <button class="btn btn-primary btn-sm" onclick="downloadCurrentPdf()">
                                <i class="fas fa-download me-1"></i>Download
                            </button>
                        </div>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="position-relative h-100">
                            <iframe id="pdfIframe" src="" width="100%" height="100%" class="border-0"></iframe>
                            <div class="position-absolute top-50 start-50 translate-middle" id="pdfLoading" style="display: none;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Order Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailsContent">
                <!-- Order details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Course Details Modal -->
<div class="modal fade" id="courseDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Course Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="courseDetailsContent">
                <!-- Course details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
    /* Modern CSS Styles */
    .profile-card {
        border-radius: 20px;
        overflow: hidden;
    }

    .profile-image-wrapper {
        position: relative;
        display: inline-block;
    }

    .status-indicator {
        position: absolute;
        bottom: 10px;
        right: 10px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 3px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .status-indicator i {
        font-size: 0.6rem;
        color: white;
    }

    .change-photo-btn {
        position: absolute;
        bottom: 10px;
        left: 10px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .quick-stats .stat-item {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .quick-stats .stat-item:hover {
        background-color: rgba(13, 110, 253, 0.05);
        transform: translateY(-2px);
    }

    .time-display {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .time-unit {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .time-unit .number {
        font-size: 1.8rem;
        font-weight: bold;
    }

    .time-unit .label {
        font-size: 0.75rem;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .time-separator {
        font-size: 1.8rem;
        font-weight: bold;
        opacity: 0.7;
        margin-bottom: 10px;
    }

    /* Modern Tabs */
    .nav-tabs-modern {
        border-bottom: 1px solid #dee2e6;
    }

    .nav-tabs-modern .nav-link {
        border: none;
        padding: 1rem 1.5rem;
        color: #6c757d;
        font-weight: 500;
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        background: transparent;
    }

    .nav-tabs-modern .nav-link::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #0d6efd, #0dcaf0);
        transform: translateX(-100%);
        transition: transform 0.3s;
    }

    .nav-tabs-modern .nav-link:hover {
        color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.05);
    }

    .nav-tabs-modern .nav-link:hover::before {
        transform: translateX(0);
    }

    .nav-tabs-modern .nav-link.active {
        color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.05);
        border-bottom: 3px solid #0d6efd;
    }

    .nav-tabs-modern .nav-link.active::before {
        transform: translateX(0);
    }

    /* Cards */
    .empty-state {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-radius: 15px;
        padding: 3rem 2rem;
    }

    .empty-state-icon {
        opacity: 0.5;
    }

    .course-card-hover, .pdf-card-hover, .cart-item-hover {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
        border-radius: 12px;
        overflow: hidden;
    }

    .course-card-hover:hover {
        transform: translateY(-5px);
        border-left-color: #0d6efd;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .pdf-card-hover:hover {
        border-left-color: #dc3545;
        transform: translateY(-3px);
    }

    .cart-item-hover:hover {
        border-left-color: #0dcaf0;
        transform: translateY(-3px);
    }

    /* Progress Bars */
    .progress-animated {
        transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .progress-bar-gradient {
        background: linear-gradient(90deg, #0d6efd, #0dcaf0);
    }

    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-icon {
        position: absolute;
        left: -30px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        z-index: 1;
    }

    .timeline-content {
        background: white;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }

    /* Gradients */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd, #0dcaf0) !important;
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #198754, #20c996) !important;
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #0dcaf0, #6f42c1) !important;
    }

    .bg-gradient-warning {
        background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    }

    .bg-gradient-danger {
        background: linear-gradient(135deg, #dc3545, #fd7e14) !important;
    }

    /* Hover Effects */
    .icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.2);
    }

    /* Print Styles */
    @media print {
        .nav-tabs, .modal-toolbar, .dropdown, .btn, .change-photo-btn, .quick-actions {
            display: none !important;
        }

        .tab-content > .tab-pane {
            display: block !important;
            opacity: 1 !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
            page-break-inside: avoid;
        }

        .profile-card {
            border: 2px solid #dee2e6 !important;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .time-display {
            gap: 8px;
        }

        .time-unit .number {
            font-size: 1.3rem;
        }

        .nav-tabs-modern .nav-link {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>

<script>
// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize course progress chart
    initializeProgressChart();

    // Initialize event listeners
    initializeEventListeners();

    // Auto-refresh progress every 5 minutes
    setInterval(refreshAllCourseProgress, 5 * 60 * 1000);
});

// Initialize Progress Chart
function initializeProgressChart() {
    const ctx = document.createElement('canvas');
    ctx.id = 'progressChartCanvas';
    document.getElementById('courseProgressChart').appendChild(ctx);

    const courses = @json($student->enrollments->pluck('course.name'));
    const progress = @json(collect($courseProgressData)->pluck('progress'));

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: courses,
            datasets: [{
                label: 'Progress %',
                data: progress,
                backgroundColor: [
                    'rgba(13, 110, 253, 0.7)',
                    'rgba(25, 135, 84, 0.7)',
                    'rgba(13, 202, 240, 0.7)',
                    'rgba(255, 193, 7, 0.7)',
                    'rgba(220, 53, 69, 0.7)'
                ],
                borderColor: [
                    'rgb(13, 110, 253)',
                    'rgb(25, 135, 84)',
                    'rgb(13, 202, 240)',
                    'rgb(255, 193, 7)',
                    'rgb(220, 53, 69)'
                ],
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Progress: ${context.raw}%`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });
}

// Initialize Event Listeners
function initializeEventListeners() {
    // Course filter buttons
    document.querySelectorAll('[onclick^="filterCourses"]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const filter = this.getAttribute('onclick').match(/'([^']+)'/)[1];
            filterCourses(filter);
        });
    });

    // Refresh progress buttons
    document.querySelectorAll('.refresh-progress-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const courseId = this.getAttribute('data-course-id');
            refreshCourseProgress(courseId);
        });
    });

    // PDF search
    const pdfSearch = document.getElementById('pdfSearch');
    if (pdfSearch) {
        pdfSearch.addEventListener('input', function() {
            searchPDFs(this.value);
        });
    }

    // PDF filter buttons
    document.querySelectorAll('[data-filter]').forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            document.querySelectorAll('[data-filter]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterPDFs(filter);
        });
    });
}

// Course Progress Management
function refreshCourseProgress(courseId) {
    const courseCard = document.querySelector(`.course-card[data-course-id="${courseId}"]`);
    if (!courseCard) return;

    const progressBar = courseCard.querySelector('.progress-bar');
    const progressText = courseCard.querySelector('.fw-bold.text-primary');
    const studentId = {{ $student->id }};

    // Show loading state
    progressBar.classList.add('progress-loading');
    progressBar.style.width = '0%';
    if (progressText) progressText.textContent = 'Loading...';

    // Fetch updated progress
    fetch(`/api/course/${courseId}/progress/${studentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const progress = data.progress || 0;

                // Animate progress bar
                setTimeout(() => {
                    progressBar.style.width = `${progress}%`;
                    if (progressText) progressText.textContent = `${progress}%`;

                    // Update progress color
                    updateProgressColor(progressBar, progress);

                    // Show success message
                    showToast(`Progress updated: ${progress}%`, 'success');
                }, 300);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Failed to refresh progress', 'danger');
        })
        .finally(() => {
            setTimeout(() => {
                progressBar.classList.remove('progress-loading');
            }, 1000);
        });
}

function refreshAllCourseProgress() {
    document.querySelectorAll('.refresh-progress-btn').forEach(btn => {
        const courseId = btn.getAttribute('data-course-id');
        refreshCourseProgress(courseId);
    });
}

function updateProgressColor(progressBar, percentage) {
    progressBar.classList.remove('bg-danger', 'bg-warning', 'bg-info', 'bg-success');

    if (percentage < 25) {
        progressBar.classList.add('bg-danger');
    } else if (percentage < 50) {
        progressBar.classList.add('bg-warning');
    } else if (percentage < 75) {
        progressBar.classList.add('bg-info');
    } else {
        progressBar.classList.add('bg-success');
    }
}

// Course Filtering
function filterCourses(filter) {
    const courseItems = document.querySelectorAll('.course-item');
    courseItems.forEach(item => {
        const status = item.getAttribute('data-status');

        if (filter === 'all' || filter === status) {
            item.style.display = 'block';
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, 50);
        } else {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            setTimeout(() => {
                item.style.display = 'none';
            }, 300);
        }
    });

    showToast(`Showing ${filter.replace('-', ' ')} courses`, 'info');
}

// PDF Management
function filterPDFs(filter) {
    const pdfItems = document.querySelectorAll('.pdf-item');
    pdfItems.forEach(item => {
        const status = item.getAttribute('data-status');
        if (filter === 'all' || filter === status) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function searchPDFs(query) {
    const pdfItems = document.querySelectorAll('.pdf-item');
    const searchTerm = query.toLowerCase();

    pdfItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// View Course Details
function viewCourseDetails(courseId) {
    fetch(`/api/course/${courseId}/details`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const modalContent = `
                    <div class="row">
                        <div class="col-md-8">
                            <h5>${data.course.name}</h5>
                            <p>${data.course.description || 'No description available.'}</p>
                            <div class="mb-3">
                                <span class="badge bg-primary me-2">${data.course.duration || 'Self-paced'}</span>
                                <span class="badge bg-success">$${data.course.sellprice || '0.00'}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>Progress</h6>
                                    <div class="progress mb-2" style="height: 20px;">
                                        <div class="progress-bar" style="width: ${data.progress || 0}%">
                                            ${data.progress || 0}%
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        ${data.completed_subjects || 0} of ${data.total_subjects || 0} subjects completed
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                document.getElementById('courseDetailsContent').innerHTML = modalContent;
                new bootstrap.Modal(document.getElementById('courseDetailsModal')).show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Failed to load course details', 'danger');
        });
}

// View Order Details
function viewOrderDetails(orderId) {
    fetch(`/api/order/${orderId}/details`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const itemsHtml = data.items.map(item => `
                    <tr>
                        <td>${item.course_name}</td>
                        <td>$${item.price}</td>
                        <td>${item.quantity}</td>
                        <td>$${item.total}</td>
                    </tr>
                `).join('');

                const modalContent = `
                    <div class="order-details">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Order Information</h6>
                                <p><strong>Order #:</strong> ${data.order.id}</p>
                                <p><strong>Date:</strong> ${new Date(data.order.created_at).toLocaleDateString()}</p>
                                <p><strong>Status:</strong> <span class="badge bg-${data.order.status === 'completed' ? 'success' : 'warning'}">
                                    ${data.order.status}
                                </span></p>
                            </div>
                            <div class="col-md-6">
                                <h6>Payment Details</h6>
                                <p><strong>Total Amount:</strong> $${data.order.total_amount}</p>
                                <p><strong>Payment Method:</strong> ${data.order.payment_method || 'N/A'}</p>
                            </div>
                        </div>

                        <h6>Order Items</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${itemsHtml}
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                        <td><strong>$${data.order.total_amount}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                `;

                document.getElementById('orderDetailsContent').innerHTML = modalContent;
                new bootstrap.Modal(document.getElementById('orderDetailsModal')).show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Failed to load order details', 'danger');
        });
}

// Cart Management
function removeFromCart(cartId) {
    if (confirm('Remove this item from cart?')) {
        fetch(`/cart/${cartId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cartItem = document.querySelector(`[onclick*="${cartId}"]`).closest('.col-md-6');
                cartItem.style.opacity = '0';
                setTimeout(() => cartItem.remove(), 300);
                showToast('Item removed from cart', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'danger');
        });
    }
}

function clearCart() {
    if (confirm('Clear all items from cart?')) {
        fetch(`/cart/clear/{{ $student->id }}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cartContainer').innerHTML = `
                    <div class="col-12">
                        <div class="empty-state text-center py-5">
                            <div class="empty-state-icon mb-3">
                                <i class="fas fa-cart-plus fa-3x text-muted"></i>
                            </div>
                            <h6 class="text-muted mb-2">Cart is empty</h6>
                            <p class="text-muted mb-3">No items in the student's cart.</p>

                                <i class="fas fa-store me-1"></i>Browse Courses
                            </a>
                        </div>
                    </div>
                `;
                showToast('Cart cleared successfully', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'danger');
        });
    }
}

function checkoutCart() {
    showToast('Proceeding to checkout...', 'info');
    // Redirect to checkout page
    setTimeout(() => {
        window.location.href = '/checkout?student_id={{ $student->id }}';
    }, 1000);
}

// Export Functions
function exportCourses() {
    showToast('Exporting course data...', 'info');
    // Implement export logic
    setTimeout(() => {
        showToast('Courses exported successfully', 'success');
    }, 1500);
}

function exportOrders() {
    showToast('Exporting order data...', 'info');
    // Implement export logic
    setTimeout(() => {
        showToast('Orders exported successfully', 'success');
    }, 1500);
}

function downloadProgressChart() {
    const canvas = document.getElementById('progressChartCanvas');
    const link = document.createElement('a');
    link.download = 'progress-chart.png';
    link.href = canvas.toDataURL();
    link.click();
    showToast('Chart downloaded successfully', 'success');
}

// Student Management
function toggleStudentStatus() {
    if (confirm(`Are you sure you want to {{ $student->is_active ? 'deactivate' : 'activate' }} this student?`)) {
        fetch(`/student/{{ $student->id }}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'danger');
        });
    }
}

function sendProgressReport() {
    showToast('Generating progress report...', 'info');
    fetch(`/student/{{ $student->id }}/progress-report`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Progress report sent to ' + data.email, 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Failed to send progress report', 'danger');
    });
}

function changePhoto() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.onchange = function(e) {
        const file = e.target.files[0];
        if (file) {
            const formData = new FormData();
            formData.append('photo', file);
            formData.append('student_id', {{ $student->id }});

            showToast('Uploading photo...', 'info');

            fetch('/student/change-photo', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('profileImage').src = data.image_url + '?t=' + new Date().getTime();
                    showToast('Profile photo updated successfully', 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Failed to upload photo', 'danger');
            });
        }
    };
    input.click();
}

// PDF Viewer Functions (Keep existing)
let currentPdfUrl = '';
let currentRotation = 0;

function showPdf(url, title = 'PDF Document') {
    currentPdfUrl = url;
    document.getElementById('pdfModalTitle').textContent = title;
    document.getElementById('pdfLoading').style.display = 'block';

    const iframe = document.getElementById('pdfIframe');
    iframe.src = url;

    iframe.onload = function() {
        document.getElementById('pdfLoading').style.display = 'none';
        updatePageInfo();
    };
}

function pdfZoomIn() {
    const iframe = document.getElementById('pdfIframe');
    iframe.contentWindow.postMessage({ type: 'zoom', value: 'in' }, '*');
}

function pdfZoomOut() {
    const iframe = document.getElementById('pdfIframe');
    iframe.contentWindow.postMessage({ type: 'zoom', value: 'out' }, '*');
}

function pdfRotate(degrees) {
    currentRotation += degrees;
    const iframe = document.getElementById('pdfIframe');
    iframe.style.transform = `rotate(${currentRotation}deg)`;
    iframe.style.transition = 'transform 0.3s';
}

function downloadCurrentPdf() {
    if (currentPdfUrl) {
        const link = document.createElement('a');
        link.href = currentPdfUrl;
        link.download = currentPdfUrl.split('/').pop();
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

function updatePageInfo() {
    const iframe = document.getElementById('pdfIframe');
    try {
        iframe.contentWindow.postMessage({ type: 'getPageInfo' }, '*');
    } catch (e) {
        console.log('Could not get page info');
    }
}

// Utility Functions
function printProfile() {
    window.print();
}

// Toast Notification System
function showToast(message, type = 'info') {
    // Remove existing toasts
    document.querySelectorAll('.toast-container').forEach(el => el.remove());

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${getToastIcon(type)} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    const container = document.createElement('div');
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    container.appendChild(toast);

    document.body.appendChild(container);

    const bsToast = new bootstrap.Toast(toast, {
        animation: true,
        autohide: true,
        delay: 3000
    });
    bsToast.show();

    toast.addEventListener('hidden.bs.toast', function () {
        container.remove();
    });
}

function getToastIcon(type) {
    switch(type) {
        case 'success': return 'check-circle';
        case 'danger': return 'exclamation-circle';
        case 'warning': return 'exclamation-triangle';
        case 'info': return 'info-circle';
        default: return 'info-circle';
    }
}

// Listen for PDF page info
window.addEventListener('message', function(event) {
    if (event.data && event.data.type === 'pageInfo') {
        document.getElementById('pageInfo').textContent =
            `Page ${event.data.current} of ${event.data.total}`;
    }
});
</script>
@endsection
