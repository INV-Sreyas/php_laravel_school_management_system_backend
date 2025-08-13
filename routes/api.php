<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeacherController;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


// Route::group([
//     'middleware' => 'api',
//     'prefix' => 'auth'
// ], function ($router) {
//     Route::post('/login',[AuthController::class,'login']);
//     Route::post('logout','AuthController@logout');  //this is an older syntax, not recommender above laravel 8
// //    Route::post('refresh','AuthController@refresh');
//     Route::post('me','AuthController@me');
// });

Route::post('/login', [AuthController::class, 'login']);

Route::group([], function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::post('/me', [AuthController::class, 'me']);
});

Route::middleware(['auth:api','admin'])->group(function() {
    Route::get('/view_teachers', [TeacherController::class, 'index']);
    Route::post('/register_teacher', [TeacherController::class, 'store']);
    Route::put('/update_teacher', [TeacherController::class, 'update']);
    Route::delete('/delete_teacher', [TeacherController::class, 'destory']);
    Route::get('/view_students', [StudentController::class, 'index']);
    Route::post('/register_student', [StudentController::class, 'store']);
    Route::put('/update_student', [StudentController::class, 'update']);
    Route::delete('/delete_student', [StudentController::class, 'destory']);

});

Route::middleware(['auth:api','teacher'])->group(function() {
    Route::put('/update_teacher', [TeacherController::class, 'update']);
    Route::get('/list_my_students', [StudentController::class, 'myStudents']);
});

Route::middleware(['auth:api','student'])->group(function() {
    Route::put('/update_student', [StudentController::class, 'update']);
});

// Route::middleware(['auth', 'role:admin,teacher'])->group(function () {
//     Route::apiResource('teachers', TeacherController::class);
// });