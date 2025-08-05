<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Features;

// Fortify Authentication Routes
Route::group(['middleware' => config('fortify.middleware', ['web'])], function () {
    $limiter = config('fortify.limiters.login');

    Route::get('/login', function () {
        return \Inertia\Inertia::render('Auth/Login');
    })->middleware(['guest:'.config('fortify.guard')])
      ->name('login');

    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $request->validate([
            config('fortify.username') => 'required|string',
            'password' => 'required|string',
        ]);

        // Use Fortify's authentication logic directly
        $credentials = $request->only([config('fortify.username'), 'password']);
        
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(config('fortify.home'));
        }

        return back()->withErrors([
            config('fortify.username') => __('The provided credentials do not match our records.'),
        ]);
    })->middleware(array_filter([
        'guest:'.config('fortify.guard'),
        $limiter ? 'throttle:'.$limiter : null,
    ]));

    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        return app(\Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class)->destroy($request);
    })->name('logout');
});



//prefix "admin"
Route::prefix('admin')->group(function() {

    //middleware "auth"
    Route::group(['middleware' => ['auth']], function () {

        //route dashboard
        Route::get('/dashboard', App\Http\Controllers\Admin\DashboardController::class)->name('admin.dashboard');
    
        //route resource lessons    
        Route::resource('/lessons', \App\Http\Controllers\Admin\LessonController::class, ['as' => 'admin']);

        //route resource classrooms    
        Route::resource('/classrooms', \App\Http\Controllers\Admin\ClassroomController::class, ['as' => 'admin']);
        
        //route student import
        Route::get('/students/import', [\App\Http\Controllers\Admin\StudentController::class, 'import'])->name('admin.students.import');

        //route student store import
        Route::post('/students/import', [\App\Http\Controllers\Admin\StudentController::class, 'storeImport'])->name('admin.students.storeImport');

        //route resource students    
        Route::resource('/students', \App\Http\Controllers\Admin\StudentController::class, ['as' => 'admin']);
    
        //route resource exams    
        Route::resource('/exams', \App\Http\Controllers\Admin\ExamController::class, ['as' => 'admin']);
        
        //custom route for create question exam
        Route::get('/exams/{exam}/questions/create', [\App\Http\Controllers\Admin\ExamController::class, 'createQuestion'])->name('admin.exams.createQuestion');

        //custom route for store question exam
        Route::post('/exams/{exam}/questions/store', [\App\Http\Controllers\Admin\ExamController::class, 'storeQuestion'])->name('admin.exams.storeQuestion');
    
        //custom route for edit question exam
        Route::get('/exams/{exam}/questions/{question}/edit', [\App\Http\Controllers\Admin\ExamController::class, 'editQuestion'])->name('admin.exams.editQuestion');

        //custom route for update question exam
        Route::put('/exams/{exam}/questions/{question}/update', [\App\Http\Controllers\Admin\ExamController::class, 'updateQuestion'])->name('admin.exams.updateQuestion');
    
        //custom route for destroy question exam
        Route::delete('/exams/{exam}/questions/{question}/destroy', [\App\Http\Controllers\Admin\ExamController::class, 'destroyQuestion'])->name('admin.exams.destroyQuestion');
    
        //route student import
        Route::get('/exams/{exam}/questions/import', [\App\Http\Controllers\Admin\ExamController::class, 'import'])->name('admin.exam.questionImport');

        //route student import
        Route::post('/exams/{exam}/questions/import', [\App\Http\Controllers\Admin\ExamController::class, 'storeImport'])->name('admin.exam.questionStoreImport');
    
        //route resource exam_sessions    
        Route::resource('/exam_sessions', \App\Http\Controllers\Admin\ExamSessionController::class, ['as' => 'admin']);
    
        //custom route for enrolle create
        Route::get('/exam_sessions/{exam_session}/enrolle/create', [\App\Http\Controllers\Admin\ExamSessionController::class, 'createEnrolle'])->name('admin.exam_sessions.createEnrolle');

        //custom route for enrolle store
        Route::post('/exam_sessions/{exam_session}/enrolle/store', [\App\Http\Controllers\Admin\ExamSessionController::class, 'storeEnrolle'])->name('admin.exam_sessions.storeEnrolle');
        
        //custom route for enrolle destroy
        Route::delete('/exam_sessions/{exam_session}/enrolle/{exam_group}/destroy', [\App\Http\Controllers\Admin\ExamSessionController::class, 'destroyEnrolle'])->name('admin.exam_sessions.destroyEnrolle');
   
        //route index reports
        Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');

        //route index reports filter
        Route::get('/reports/filter', [\App\Http\Controllers\Admin\ReportController::class, 'filter'])->name('admin.reports.filter');

        //route index reports export
        Route::get('/reports/export', [\App\Http\Controllers\Admin\ReportController::class, 'export'])->name('admin.reports.export');

        //route peserta PMB
        Route::get('/peserta-pmb', [\App\Http\Controllers\Admin\PesertaPmbController::class, 'index'])->name('admin.peserta-pmb.index');

        //route face logs
        Route::get('/face-logs', [\App\Http\Controllers\Admin\FaceLogController::class, 'index'])->name('admin.face-logs.index');
        
        // API Routes for Python
        Route::prefix('api/python')->group(function () {
            Route::get('/pmb/peserta', [\App\Http\Controllers\Api\PmbApiController::class, 'getAllPeserta'])->name('api.python.pmb.peserta');
            Route::get('/pmb/peserta/email', [\App\Http\Controllers\Api\PmbApiController::class, 'getPesertaByEmail'])->name('api.python.pmb.peserta.email');
            Route::get('/pmb/stats', [\App\Http\Controllers\Api\PmbApiController::class, 'getStats'])->name('api.python.pmb.stats');
            Route::get('/pmb/test', [\App\Http\Controllers\Api\PmbApiController::class, 'testConnection'])->name('api.python.pmb.test');
        });
    });
});

// API Routes for Python (outside admin middleware)
Route::prefix('api/python')->group(function () {
    Route::get('/pmb/peserta', [\App\Http\Controllers\Api\PmbApiController::class, 'getAllPeserta'])->name('api.python.pmb.peserta.public');
    Route::get('/pmb/peserta/email', [\App\Http\Controllers\Api\PmbApiController::class, 'getPesertaByEmail'])->name('api.python.pmb.peserta.email.public');
    Route::get('/pmb/stats', [\App\Http\Controllers\Api\PmbApiController::class, 'getStats'])->name('api.python.pmb.stats.public');
    Route::get('/pmb/test', [\App\Http\Controllers\Api\PmbApiController::class, 'testConnection'])->name('api.python.pmb.test.public');
});

//route homepage
Route::get('/', function () {

    //cek session student
    if(auth()->guard('student')->check()) {
        return redirect()->route('student.dashboard');
    }

    //return view login
    return \Inertia\Inertia::render('Student/Login/Index');
});

//login students (without CSRF protection for now)
Route::post('/students/login', [\App\Http\Controllers\Student\LoginController::class, 'login'])->name('student.login')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
Route::post('/students/logout', [\App\Http\Controllers\Student\LoginController::class, 'logout'])->name('student.logout');

//prefix "student"
Route::prefix('student')->group(function() {

    //middleware "student"
    Route::group(['middleware' => 'student'], function () {
        
        //route dashboard
        Route::get('/dashboard', App\Http\Controllers\Student\DashboardController::class)->name('student.dashboard');
    
        //route exam confirmation
        Route::get('/exam-confirmation/{id}', [App\Http\Controllers\Student\ExamController::class, 'confirmation'])->name('student.exams.confirmation');
    
        //route exam start
        Route::get('/exam-start/{id}', [App\Http\Controllers\Student\ExamController::class, 'startExam'])->name('student.exams.startExam');
        
        //route face verification before exam
        Route::post('/exam/face-verify', [App\Http\Controllers\Student\ExamController::class, 'verifyFace'])->name('student.exam.face-verify');
        
        //route periodic monitoring during exam
        Route::post('/exam/monitor', [App\Http\Controllers\Student\ExamController::class, 'monitor'])->name('student.exam.monitor');
        
        //route log tab switching
        Route::post('/exam/tab-switch', [App\Http\Controllers\Student\ExamController::class, 'logTabSwitch'])->name('student.exam.tab-switch');
        
         //route exam show
         Route::get('/exam/{id}/{page}', [App\Http\Controllers\Student\ExamController::class, 'show'])->name('student.exams.show');
    
        //route exam update duration
        Route::put('/exam-duration/update/{grade_id}', [App\Http\Controllers\Student\ExamController::class, 'updateDuration'])->name('student.exams.update_duration');
        
        //route answer question
        Route::post('/exam-answer', [App\Http\Controllers\Student\ExamController::class, 'answerQuestion'])->name('student.exams.answerQuestion');
        
        //route exam end
        Route::post('/exam-end', [App\Http\Controllers\Student\ExamController::class, 'endExam'])->name('student.exams.endExam');
        
        //route exam result
        Route::get('/exam-result/{exam_group_id}', [App\Http\Controllers\Student\ExamController::class, 'resultExam'])->name('student.exams.resultExam');
    });

});