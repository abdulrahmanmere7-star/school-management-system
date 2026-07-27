<?php

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| student Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//==============================Translate all pages============================
Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth:teacher']
    ],
    function () {

        //==============================dashboard============================
        Route::get('/teacher/dashboard', function () {

            $ids = Teacher::findorFail(auth()->user()->id)->Sections()->pluck('section_id');
            $data['count_sections'] = $ids->count();
            $data['count_students'] = \App\Models\Student::whereIn('section_id', $ids)->count();

            //        $ids = DB::table('teacher_section')->where('teacher_id',auth()->user()->id)->pluck('section_id');
            //        $count_sections =  $ids->count();
            //        $count_students = DB::table('students')->whereIn('section_id',$ids)->count();
            return view('pages.Teachers.dashboard.dashboard', $data);
        });

        Route::group(['namespace' => 'Teachers\dashboard'], function () {
            //==============================students============================
            Route::get('student_t', 'StudentController@index')->name('student_t.index');
            Route::get('sections_t', 'StudentController@sections')->name('sections_t');
            Route::post('attendance_t', 'StudentController@attendance')->name('attendance_t');
            Route::post('edit_attendance_t', 'StudentController@editAttendance')->name('attendance_t.edit');
            Route::get('attendance_report_t', 'StudentController@attendanceReport')->name('attendance_t.report');
            Route::post('attendance_report_t', 'StudentController@attendanceSearch')->name('attendance_t.search');
            Route::resource('quizzes_t', 'QuizzController');
            Route::resource('questions_t', 'QuestionController');
            Route::resource('online_zoom_classes', 'OnlineZoomClassesController');
            Route::get('/indirect', 'OnlineZoomClassesController@indirectCreate')->name('indirect.teacher.create');
            Route::post('/indirect', 'OnlineZoomClassesController@storeIndirect')->name('indirect.teacher.store');
            Route::get('profile', 'ProfileController@index')->name('profile.show');
            Route::post('profile/{id}', 'ProfileController@update')->name('profile.update');
            Route::get('student_quizze_t/{id}', 'QuizzController@student_quizze')->name('student_t.quizze');
            Route::post('repeat_quizze_t', 'QuizzController@repeat_quizze')->name('repeat_t.quizze');
            Route::get('download_file_te/{filename}', 'LibraryController@downloadAttachment')->name('downloadAttachment_te');
            Route::resource('library_te', 'LibraryController');
        });
    }
);
