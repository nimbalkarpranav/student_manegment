<?php

use App\Http\Controllers\Admin\AdminExamController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Corses;
use App\Http\Controllers\indrolement;
use App\Http\Controllers\manetores;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Sections;
use App\Http\Controllers\Session;
use App\Http\Controllers\SessionProgressController;
use App\Http\Controllers\student;
use App\Http\Controllers\subject;
use App\Http\Controllers\subjects;
use App\Http\Controllers\Teacher\StudentController;
use App\Http\Controllers\teacherController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\UploadedPdfController;
use App\Http\Controllers\UserActivityController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', action: function () {
    return view('layoute');
})->name('admin.dashboard');


Route::get('/profile', function () {
    return view('auth.profile');
})->name('profile.name');
Route::get('/studentprofile', function () {
    return view('pages.students.profile');
});

Route::get('/profileup/{student}', [AuthController::class, 'edit'])->name('auth.edit');
Route::put('/profileup/{student}', [AuthController::class, 'update'])->name('auth.update');

Route::get('/student', function () {
    return view('pages.students.create');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('auth.login');


Route::get('register',function(){
    return view('auth.register');
});
Route::post('register',[AuthController::class,'register'])->name('auth.register');

Route::resource('/student', student::class);
Route::resource('/subject', subjects::class);
Route::resource('/section', Sections::class);
Route::resource('/session', Session::class);
Route::resource('/corse', Corses::class);
Route::resource('/indrelmenet', indrolement::class);

Route::get('indrelmenet/requests', [Indrolement::class, 'requests'])->name('indrelmenet.requests');
Route::post('indrelmenet/{id}/status', [Indrolement::class, 'updateStatus'])->name('indrelmenet.updateStatus');


Route::get('request',function(){
    return view('pages.indrolmenet.requests');
});

// Subject Routes
Route::resource('subject', subjects::class);

// Section Routes
Route::get('subject/{id}/sections', [Sections::class, 'index'])->name('section.index');
Route::resource('section', Sections::class)->except(['index']);


Route::post('/login', [AuthController::class, 'login'])->name('login.auth');
Route::get('subjects/{subject}/sections/create', [Sections::class, 'create'])->name('section.create');
Route::post('subjects/{subject}/sections', [Sections::class, 'store'])->name('section.store');

Route::get('/sessions', [ Sections::class, 'index'])->name('session.index');



// Route::get("/home",function(){
//     return view("auth.edit");
// });



/////student dashabord route /

Route::get('studentdashabord',function(){
    return view('Student_dashabord.index');
})->name('student.dashboard');


Route::get('teacherdashboard',function(){
    return view('Teacherdashboard.dashboard');
})->name('teacher.dashboard');


Route::patch('/students/{id}/toggle', [AuthController::class, 'toggleStatus'])->name('student.toggle');
Route::get('/sections/{subject_id}', [Sections::class, 'index'])->name('section.index');
Route::get('/sessions', [Session::class, 'index'])->name('session.index');
 Route::get('session/create/{section_id?}', [Session::class, 'create'])->name('session.create');

Route::get('/session/create/{section_id?}', [Session::class, 'create'])->name('session.create');
Route::delete('/session/{session}', [Session::class, 'destroy'])->name('session.destroy');



Route::post('/indrolement/status/{id}', [Indrolement::class, 'updateStatus'])->name('indrelmenet.updateStatus');
Route::get('/upload-pdf', [Indrolement::class, 'pdfcreate'])->name('pdf.form');
Route::post('/upload-pdf', [Indrolement::class, 'uploadPdf'])->name('pdf.upload');

// Route::get('showpdf',function(){
// return view('showpdf');
// });
Route::get('showpdf', [Indrolement::class, 'showpdf']);


Route::get('/admin/orders', [OrderController::class, 'adminOrders']);
Route::get('/admin/orders/{id}', [OrderController::class, 'adminOrderDetails']);
Route::post('/admin/orders/confirm/{id}', [OrderController::class, 'confirmOrder']);




 use App\Http\Controllers\DashboardController;

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('admin.dashboard');

// Route::get('/admin/students/{id}', [UploadedPdfController::class, 'show'])
//     ->name('student.show');
Route::get('/student/{id}/view', [AuthController::class, 'show'])->name('student.show');




     Route::get('/admin/pdf/approve/{id}', [AuthController::class, 'approvePdf'])->name('pdf.approve');
Route::get('/admin/pdf/reject/{id}', [AuthController::class, 'rejectPdf'])->name('pdf.reject');


Route::get('/students/time-report', [UserActivityController::class, 'index'])
     ->name('students.time.report');


         Route::post('/session/progress/mark', [SessionProgressController::class, 'markStep']);
    Route::get('/session/{id}/progress', [SessionProgressController::class, 'getProgress']);
use App\Http\Controllers\LessonController;

Route::get('/lessons', [LessonController::class, 'index'])->name('lessons.index');
Route::get('/lessons/create', [LessonController::class, 'create'])->name('lessons.create');
Route::post('/lessons/store', [LessonController::class, 'store'])->name('lessons.store');


Route::get('/get-subjects/{course_id}', [LessonController::class, 'getSubjects']);
Route::get('/get-sections/{subject_id}', [LessonController::class, 'getSections']);
Route::get('/section/{section_id}/progress/{user_id}', [SessionProgressController::class, 'getSectionProgress']);


Route::middleware(['auth'])->group(function () {

    Route::get('/admin/exams', [AdminExamController::class, 'index']);
    Route::get('/exams/create', [AdminExamController::class, 'create']);
    Route::post('/admin/exams', [AdminExamController::class, 'store']);

    Route::get('/admin/exams/{exam}/questions', [AdminExamController::class, 'questions']);
    Route::post('/admin/exams/{exam}/questions', [AdminExamController::class, 'storeQuestion']);

});

// Student Exam Routes
Route::middleware('auth')->group(function () {
    Route::get('/exams/{exam}', [ ExamController::class, 'show'])->name('student.exams.show');
    Route::post('/exams/{exam}/submit', [ExamController::class, 'submit'])->name('student.exams.submit');
    Route::get('/exams/{exam}/result', [ExamController::class, 'result'])->name('student.exams.result');
    Route::post('/student/exams/{exam}/submit', [ExamController::class, 'submit'])->name('student.exams.submit');
    Route::get('/student/exams/{exam}', [ExamController::class, 'show'])->name('student.exams.show');

});


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/exams/live', [ExamController::class, 'liveExamPage'])->name('admin.exams.live');
    Route::post('/admin/exams/live/start', [ExamController::class, 'startLiveExam'])->name('admin.exams.live.start');
    Route::post('/admin/exams/live/stop', [ExamController::class, 'stopLiveExam'])
    ->name('admin.exams.live.stop');

});
Route::resource('teachers', teacherController::class);

Route::get('teachers/{id}/assign-subjects',[TeacherController::class,'assignForm'])->name('teachers.assign-subjects');
Route::post('teachers/{id}/assign-subjects',[TeacherController::class,'assign'])->name('teachers.assign-subjects.update');



// Route::prefix('teacher')->middleware('auth.teacher')->group(function() {
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
//     Route::get('/subject/{id}/notes', [TeacherController::class, 'addNotes'])->name('teacher.subject.notes');
//     Route::get('/subject/{id}/video', [TeacherController::class, 'addVideo'])->name('teacher.subject.video');
//     Route::get('/subject/{id}/exam', [TeacherController::class, 'createExam'])->name('teacher.subject.exam');
// });
Route::get('/teacher/students',[TeacherController::class,'teacherStudents']);
Route::get('/teacher/subject-students/{id}',[TeacherController::class,'subjectStudents']);



Route::get('/teacher/subject/{id}/students',
[StudentController::class,'studentsBySubject'])
->name('teacher.students');


Route::get('/subject-students/{id}', [StudentController::class,'students']);

Route::get('/teacher/dashboard',[TeacherDashboardController::class,'dashboard'])
->middleware('auth:teacher');


Route::get('/teacher/subject/{id}/students',
[TeacherDashboardController::class,'students'])
->name('teacher.subject.students')
->middleware('auth:teacher');
