<?php

use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Corses;
use App\Http\Controllers\Devices;
use App\Http\Controllers\Indrolement;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Sections;
use App\Http\Controllers\Session;
use App\Http\Controllers\SessionProgressController;
use App\Http\Controllers\UserActivityController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [AuthController::class, 'applogin']);

Route::post('/applogin', [AuthController::class, 'applogin']);


Route::post('/applogin', [AuthController::class, 'applogin']);

 Route::middleware('auth:sanctum')->get('/indrolements', [ Indrolement::class, 'Apiindex']);
// Route::get('/indrolements', [Indrolement::class, 'Apiindex']);

Route::get('/allcourses', [Indrolement::class, 'allCourses']);
Route::get('/courses/{id}/subjects', [Corses::class, 'getSubjects']);
 Route::get('/subjects/{subject_id}/sections', [Sections::class, 'getSectionsBySubject']);
// Route::get('/sections/{section_id}/sessions', [Session::class, 'getSessionsBySection']);
 Route::get('/sections/{section_id}/sessions', [Session::class, 'getSessionsBySection']);
Route::middleware('auth:sanctum')->get('/sections/{section_id}/sessions', [Session::class, 'getSessionsBySection']);


Route::post('/register', [AuthController::class, 'appregister']);

Route::middleware('auth:sanctum')->get('/profile', [AuthController::class, 'profile']);

use App\Http\Controllers\EnrollmentRequestController;
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::get('/cart/list', [CartController::class, 'cartList']);
    Route::post('/cart/remove', [CartController::class, 'removeFromCart']);

});

Route::middleware('auth:sanctum')->post('/checkout', [Indrolement::class, 'checkout']);


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/payment/pay', [PaymentController::class, 'pay']);
    Route::get('/payment/history', [PaymentController::class, 'paymentHistory']);
    Route::post('/upload-pdf', [Indrolement::class, 'uploadPdf']);


});

Route::get('/upload-pdf', [Indrolement::class, 'showapi']);



Route::middleware('auth:sanctum')->group(function () {
    Route::post('/checkout', [OrderController::class, 'checkout']);
    Route::post('/payment-success', [OrderController::class, 'paymentSuccess']);
    Route::get('/order/{id}', [OrderController::class, 'orderDetails']);
    Route::get('/orders', [OrderController::class, 'orderHistory']);
    Route::get('/orders', [OrderController::class, 'myOrders']);
 // if you created orderHistory earlier
});
Route::middleware('auth:sanctum')->get('/profile', [AuthController::class, 'profile']);



/////////////////////////////////////  verify password and change password //////////////////////

Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
Route::post('/verify-old-password', [AuthController::class, 'verifyOldPassword']);
Route::post('/update-password', [AuthController::class, 'updatePassword']);

Route::middleware('auth:sanctum')->get('/login-activity', [AuthController::class, 'loginActivity']);


////////////////////////////////////////////////divices mang///////////////////////////////////////////////////////////////////
// ////


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/devices', [Devices::class, 'devices']);
    Route::post('/logout-device', [Devices::class, 'logoutDevice']);
    Route::post('/logout-all-devices', [Devices::class, 'logoutAllDevices']);
});



// routes/api.php
Route::post('/two-factor-toggle', [AuthController::class, 'toggleTwoFactor']);
Route::get('/two-factor-status/{userId}', [AuthController::class, 'getTwoFactorStatus']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);



Route::post('/session/complete', [Sections::class, 'markCompleted']);
Route::get('/student/progress/{course_id}/{section_id}/{user_id}', [session    ::class, 'checkProgress']);








Route::get('/notifications/{userId}', function ($userId) {
    $user = \App\Models\User::find($userId);
    return $user->notifications;
});





Route::post('/session/{id}/unlock', [Session::class, 'unlockSession']);
Route::post('/session/{id}/lock', [Session::class, 'lockSession']);


Route::post('/save-time', [App\Http\Controllers\UserActivityController::class, 'saveTime']);
// Route::post('/activity/start', [ UserActivityController::class, 'start']);
// Route::post('/activity/stop', [UserActivityController::class, 'stop']);


    Route::post('/session/progress/mark', [SessionProgressController::class, 'markStep']);
    Route::get('/session/{id}/progress', [SessionProgressController::class, 'getProgress']);
Route::post('/progress/update', [SessionProgressController::class, 'update']);

// Route::get('/subject/{subject_id}/sections/progress', [SessionProgressController::class, 'getSectionsWithProgress']);
// Route::get('/subject/{subject_id}/sections', [SessionProgressController::class, 'fetchSectionsWithProgress']);
Route::get('/section/{section_id}/progress/{user_id}', [SessionProgressController::class, 'getSectionProgress']);

Route::get('/subject/{subjectId}/progress/{userId}', [SessionProgressController::class, 'getSubjectProgress']);


Route::get('/course/{courseId}/progress/{userId}', [SessionProgressController::class, 'getCourseProgress']);


 Route::middleware('auth:sanctum')->group(function () {
    Route::get('/exams/{exam}', [ ExamController::class, 'show'])->name('student.exams.show');

    Route::get('/sections/{id}/exams', [ExamController::class, 'examsBySection']);
    Route::post('/exams/{id}/start', [ExamController::class, 'startExam']);
    Route::get('/exams/{id}/questions', [ExamController::class, 'getQuestions']);
    Route::post('/exams/{id}/submit', [ExamController::class, 'submitExam']);
    Route::get('/exams/{id}/result', [ExamController::class, 'result']);
});


// Route::middleware('auth:sanctum')->get(
//     '/exams/{exam}',
//     [ExamController::class, 'show']
// );
Route::middleware('auth:sanctum')->get('/exams/{exam}', [ExamController::class, 'Apishow']);
