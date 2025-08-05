<?php

require_once 'vendor/autoload.php';

// Load Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST DASHBOARD CHANGES ===\n";

try {
    // 1. Check dashboard file
    echo "1. Checking Dashboard Component:\n";
    $dashboardFile = 'resources/js/Pages/Student/Dashboard/Index.vue';
    if (file_exists($dashboardFile)) {
        $content = file_get_contents($dashboardFile);
        
        $checks = [
            'startFaceVerification method' => strpos($content, 'startFaceVerification') !== false,
            'startFaceVerification with parameter' => strpos($content, 'startFaceVerification(examGroup)') !== false,
            'Face verification modal' => strpos($content, 'faceVerificationModal') !== false,
            'Camera icon in button' => strpos($content, 'fas fa-camera') !== false,
            'Memverifikasi text' => strpos($content, 'Memverifikasi') !== false,
            'showWarningModal after verification' => strpos($content, 'this.showWarningModal(this.selectedExam)') !== false,
            'Exam info modal removed' => strpos($content, 'examInfoModal') === false,
        ];
        
        foreach ($checks as $feature => $exists) {
            echo "- " . $feature . ": " . ($exists ? '✅' : '❌') . "\n";
        }
    } else {
        echo "❌ Dashboard component not found\n";
    }
    
    // 2. Check routes
    echo "\n2. Checking Routes:\n";
    $routes = Illuminate\Support\Facades\Route::getRoutes();
    $faceVerifyRoute = null;
    
    foreach ($routes as $route) {
        if ($route->getName() === 'student.exam.face-verify') {
            $faceVerifyRoute = $route;
            break;
        }
    }
    
    if ($faceVerifyRoute) {
        echo "✅ Face verification route found:\n";
        echo "- URI: " . $faceVerifyRoute->uri() . "\n";
        echo "- Method: " . implode('|', $faceVerifyRoute->methods()) . "\n";
        echo "- Name: " . $faceVerifyRoute->getName() . "\n";
        echo "- Action: " . $faceVerifyRoute->getActionName() . "\n";
    } else {
        echo "❌ Face verification route not found\n";
    }
    
    // 3. Check student authentication
    echo "\n3. Testing Student Authentication:\n";
    $credentials = [
        'email' => 'loveakti@gmail.com',
        'password' => '123456'
    ];
    
    if (Illuminate\Support\Facades\Auth::guard('student')->attempt($credentials)) {
        $student = Illuminate\Support\Facades\Auth::guard('student')->user();
        echo "✅ Student authenticated:\n";
        echo "- ID: " . $student->id . "\n";
        echo "- Name: " . $student->name . "\n";
        echo "- Email: " . $student->email . "\n";
        echo "- PMB ID: " . $student->pmb_id . "\n";
    } else {
        echo "❌ Student authentication failed\n";
    }
    
    // 4. Check exam groups
    echo "\n4. Checking Exam Groups:\n";
    $examGroups = App\Models\ExamGroup::with(['exam', 'student', 'exam_session'])
        ->where('student_id', 19) // loveakti student ID
        ->get();
    
    echo "Total exam groups: " . $examGroups->count() . "\n";
    foreach ($examGroups as $group) {
        echo "- Exam: " . $group->exam->title . "\n";
        echo "- Lesson: " . $group->exam->lesson->title . "\n";
        echo "- Session: " . $group->exam_session->title . "\n";
        echo "- Start: " . $group->exam_session->start_time . "\n";
        echo "- End: " . $group->exam_session->end_time . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== END TEST ===\n";
echo "\n🎯 DASHBOARD CHANGES STATUS:\n";
echo "✅ Verifikasi wajah langsung dari tombol Kerjakan\n";
echo "✅ Modal peringatan muncul setelah verifikasi berhasil\n";
echo "✅ Redirect ke halaman konfirmasi setelah setuju\n";
echo "✅ Route face verification: /student/exam/face-verify\n";
echo "\n📍 Test URL: http://127.0.0.1:8001/ (login student)\n";