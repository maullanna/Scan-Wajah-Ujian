<?php

namespace App\Http\Controllers\Student;

use Carbon\Carbon;
use App\Models\Grade;
use App\Models\Answer;
use App\Models\Question;
use App\Models\ExamGroup;
use App\Models\FaceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;

class ExamController extends Controller
{
        /**
     * Face verification before starting exam
     *
     * @param  mixed $request
     * @return void
     */
    public function verifyFace(Request $request)
    {
        try {
            // Get student data
            $student = auth()->guard('student')->user();
            
            // Ambil data peserta dari PMB API berdasarkan email siswa CBT
            $pmbService = new \App\Services\PmbApiService();
            $pmbStudent = $pmbService->getPesertaByEmail($student->email);
            
            if (!$pmbStudent) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Data peserta tidak ditemukan di PMB. Pastikan email Anda terdaftar di website PMB.'
                ]);
            }
            
            if (empty($pmbStudent['foto_url'])) {
                // Temporary bypass for testing - remove this in production
                if (env('APP_ENV') === 'local') {
                    \Log::info('Bypassing face verification for testing - no photo in PMB');
                    return response()->json([
                        'success' => true,
                        'message' => 'Verifikasi wajah berhasil! (Testing mode - Foto PMB belum diupload)',
                        'warning' => 'Untuk production, silakan upload foto di PMB terlebih dahulu'
                    ]);
                }
                
                return response()->json([
                    'success' => false, 
                    'message' => 'VALIDASI GAGAL: Foto referensi tidak tersedia',
                    'details' => [
                        'error_type' => 'missing_reference_photo',
                        'student_email' => $student->email,
                        'pmb_id' => $student->pmb_id,
                        'solution' => 'Upload foto di website PMB terlebih dahulu',
                        'pmb_url' => env('PMB_API_URL', 'http://127.0.0.1:8000')
                    ]
                ]);
            }

            // Kirim ke Python API
            try {
                $pythonResponse = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'X-API-KEY' => env('PYTHON_API_KEY', 'rahasia-cbt-123')
                ])->timeout(30)->post(env('PYTHON_API_URL', 'http://127.0.0.1:5001') . '/verify', [
                    'nama' => $pmbStudent['nama'],
                    'foto_ref' => $pmbStudent['foto_url'],
                    'capture_path' => $request->capture_path
                ]);

                if ($pythonResponse->successful()) {
                    $result = $pythonResponse->json();
                    
                    if ($result['success'] && ($result['match'] ?? false)) {
                        return response()->json([
                            'success' => true,
                            'message' => 'VALIDASI BERHASIL: Verifikasi wajah berhasil!'
                        ]);
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'VALIDASI GAGAL: Wajah tidak cocok dengan foto referensi',
                            'details' => [
                                'error_type' => 'face_mismatch',
                                'solution' => 'Pastikan wajah Anda jelas di kamera dan sesuai dengan foto di data PMB',
                                'student_name' => $pmbStudent['nama'],
                                'timestamp' => now()->format('Y-m-d H:i:s')
                            ]
                        ]);
                    }
                }

                return response()->json([
                    'success' => false,
                    'message' => 'VALIDASI GAGAL: Tidak dapat terhubung ke sistem verifikasi wajah',
                    'details' => [
                        'error_type' => 'python_api_error',
                        'status_code' => $pythonResponse->status(),
                        'response' => $pythonResponse->body(),
                        'solution' => 'Silakan coba lagi dalam beberapa saat atau hubungi administrator',
                        'python_url' => env('PYTHON_API_URL', 'http://127.0.0.1:5001'),
                        'timestamp' => now()->format('Y-m-d H:i:s')
                    ]
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'VALIDASI GAGAL: Tidak dapat terhubung ke sistem verifikasi wajah',
                    'details' => [
                        'error_type' => 'python_api_connection_error',
                        'error_message' => $e->getMessage(),
                        'solution' => 'Pastikan Python Face API berjalan di port 5001',
                        'python_url' => env('PYTHON_API_URL', 'http://127.0.0.1:5001'),
                        'timestamp' => now()->format('Y-m-d H:i:s')
                    ]
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Face verification error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'VALIDASI GAGAL: Terjadi kesalahan pada sistem verifikasi wajah',
                'details' => [
                    'error_type' => 'system_error',
                    'error_message' => $e->getMessage(),
                    'solution' => 'Silakan coba lagi atau hubungi administrator',
                    'timestamp' => now()->format('Y-m-d H:i:s')
                ]
            ]);
        }
    }

    /**
     * Periodic monitoring during exam
     *
     * @param  mixed $request
     * @return void
     */
    public function monitor(Request $request)
    {
        try {
            // Get student data
            $student = auth()->guard('student')->user();
            
            // Ambil data peserta dari PMB API berdasarkan email siswa CBT
            $response = Http::withToken(env('PMB_API_TOKEN'))
                ->timeout(10)
                ->get(env('PMB_API_URL') . '/api/peserta', [
                    'email' => $student->email
                ]);
            
            if (!$response->successful()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Gagal mengambil data dari PMB API.'
                ]);
            }
            
            $pmbData = $response->json();
            
            // Find matching PMB data by email
            $pmbStudent = collect($pmbData)->firstWhere('email', $student->email);
            
            if (!$pmbStudent) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Data peserta tidak ditemukan di PMB. Pastikan email Anda terdaftar di website PMB.'
                ]);
            }
            
            if (empty($pmbStudent['foto_url'])) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Foto referensi tidak tersedia. Silakan lengkapi data foto di website PMB terlebih dahulu.'
                ]);
            }

            // Kirim ke Python API
            $pythonResponse = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-API-KEY' => env('PYTHON_API_KEY', 'rahasia-cbt-123')
            ])->timeout(30)->post(env('PYTHON_API_URL', 'http://127.0.0.1:5001') . '/verify', [
                'nama' => $pmbStudent['nama'],
                'foto_ref' => $pmbStudent['foto_url'],
                'capture_path' => $request->capture_path
            ]);

            if ($pythonResponse->successful()) {
                $result = $pythonResponse->json();
                
                // Save to FaceLog
                FaceLog::create([
                    'peserta_id' => $student->id,
                    'match' => $result['match'] ?? false,
                    'distance' => $result['distance'] ?? null,
                    'capture_path' => $request->capture_path,
                    'ref_path' => $pmbStudent['foto_url'],
                    'type' => 'periodic_monitoring'
                ]);

                return response()->json([
                    'success' => true,
                    'match' => $result['match'] ?? false,
                    'distance' => $result['distance'] ?? null,
                    'message' => $result['match'] ? 'Verifikasi berhasil' : 'Wajah tidak cocok'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke sistem verifikasi wajah.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Periodic monitoring error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada monitoring periodik.'
            ]);
        }
    }

    /**
     * Log tab switching during exam
     *
     * @param  mixed $request
     * @return void
     */
    public function logTabSwitch(Request $request)
    {
        try {
            $student = auth()->guard('student')->user();
            
            FaceLog::create([
                'peserta_id' => $student->id,
                'match' => false,
                'distance' => null,
                'capture_path' => null,
                'ref_path' => null,
                'type' => 'tab_switch'
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Tab switch logging error: ' . $e->getMessage());
            return response()->json(['success' => false]);
        }
    }

        /**
     * confirmation
     *
     * @param  mixed $id
     * @return void
     */
    public function confirmation($id)
    {
        //get exam group
        $exam_group = ExamGroup::with('exam.lesson', 'exam_session', 'student.classroom')
                    ->where('student_id', auth()->guard('student')->user()->id)
                    ->where('id', $id)
                    ->first();

        //get grade / nilai
        $grade = Grade::where('exam_id', $exam_group->exam->id)
                    ->where('exam_session_id', $exam_group->exam_session->id)
                    ->where('student_id', auth()->guard('student')->user()->id)
                    ->first();
        
        //return with inertia
        return inertia('Student/Exams/Confirmation', [
            'exam_group' => $exam_group,
            'grade' => $grade,
        ]);
    }

    /**
     * startExam
     *
     * @param  mixed $id
     * @return void
     */
    public function startExam($id)
    {
        //get exam group
        $exam_group = ExamGroup::with('exam.lesson', 'exam_session', 'student.classroom')
                    ->where('student_id', auth()->guard('student')->user()->id)
                    ->where('id', $id)
                    ->first();

        //get grade / nilai
        $grade = Grade::where('exam_id', $exam_group->exam->id)
                    ->where('exam_session_id', $exam_group->exam_session->id)
                    ->where('student_id', auth()->guard('student')->user()->id)
                    ->first();

        //update start time di table grades
        $grade->start_time = Carbon::now();
        $grade->update();

        //cek apakah questions / soal ujian di random
        if($exam_group->exam->random_question == 'Y') {

            //get questions / soal ujian
            $questions = Question::where('exam_id', $exam_group->exam->id)->inRandomOrder()->get();

        } else {

            //get questions / soal ujian
            $questions = Question::where('exam_id', $exam_group->exam->id)->get();

        }

        //define pilihan jawaban default
        $question_order = 1;

        foreach ($questions as $question) {

            //buat array jawaban / answer
            $options = [1,2];
            if(!empty($question->option_3)) $options[] = 3;
            if(!empty($question->option_4)) $options[] = 4;
            if(!empty($question->option_5)) $options[] = 5;

            //acak jawaban / answer
            if($exam_group->exam->random_answer == 'Y') {
                shuffle($options);
            }

            //cek apakah sudah ada data jawaban
            $answer = Answer::where('student_id', auth()->guard('student')->user()->id)
                    ->where('exam_id', $exam_group->exam->id)
                    ->where('exam_session_id', $exam_group->exam_session->id)
                    ->where('question_id', $question->id)
                    ->first();

            //jika sudah ada jawaban / answer
            if($answer) {

                //update urutan question / soal
                $answer->question_order = $question_order;
                $answer->update();

            } else {

                //buat jawaban default baru
                Answer::create([
                    'exam_id'           => $exam_group->exam->id,
                    'exam_session_id'   => $exam_group->exam_session->id,
                    'question_id'       => $question->id,
                    'student_id'        => auth()->guard('student')->user()->id,
                    'question_order'    => $question_order,
                    'answer_order'      => implode(",", $options),
                    'answer'            => 0,
                    'is_correct'        => 'N',
                    'category'          => $question->category ?? 'Umum',
                ]);

            }
            $question_order++;

        }

        //redirect ke ujian halaman 1
        return redirect()->route('student.exams.show', [
            'id'    => $exam_group->id, 
            'page'  => 1
        ]);   
    }
    
    /**
     * show
     *
     * @param  mixed $id
     * @param  mixed $page
     * @return void
     */
    public function show($id, $page)
    {
        //get exam group
        $exam_group = ExamGroup::with('exam.lesson', 'exam_session', 'student.classroom')
                    ->where('student_id', auth()->guard('student')->user()->id)
                    ->where('id', $id)
                    ->first();

        if(!$exam_group) {
            return redirect()->route('student.dashboard');
        }

        //get all questions
        $all_questions = Answer::with('question')
                        ->where('student_id', auth()->guard('student')->user()->id)
                        ->where('exam_id', $exam_group->exam->id)
                        ->orderBy('question_order', 'ASC')
                        ->get();

        //count all question answered
        $question_answered = Answer::with('question')
                        ->where('student_id', auth()->guard('student')->user()->id)
                        ->where('exam_id', $exam_group->exam->id)
                        ->where('answer', '!=', 0)
                        ->count();


        //get question active
        $question_active = Answer::with('question.exam')
                        ->where('student_id', auth()->guard('student')->user()->id)
                        ->where('exam_id', $exam_group->exam->id)
                        ->where('question_order', $page)
                        ->first();
        
        //explode atau pecah jawaban
        if ($question_active) {
            $answer_order = explode(",", $question_active->answer_order);
        } else  {
            $answer_order = [];
        }

        //get duration
        $duration = Grade::where('exam_id', $exam_group->exam->id)
                    ->where('exam_session_id', $exam_group->exam_session->id)
                    ->where('student_id', auth()->guard('student')->user()->id)
                    ->first();

        //return with inertia
        return inertia('Student/Exams/Show', [
            'id'                => (int) $id,
            'page'              => (int) $page,
            'exam_group'        => $exam_group,
            'all_questions'     => $all_questions,
            'question_answered' => $question_answered,
            'question_active'   => $question_active,
            'answer_order'      => $answer_order,
            'duration'          => $duration,
        ]); 
    }

        /**
     * updateDuration
     *
     * @param  mixed $request
     * @param  mixed $grade_id
     * @return void
     */
    public function updateDuration(Request $request, $grade_id)
    {
        $grade = Grade::find($grade_id);
        $grade->duration = $request->duration;
        $grade->update();

        return response()->json([
            'success'  => true,
            'message' => 'Duration updated successfully.'
        ]);
    }

    /**
     * answerQuestion
     *
     * @param  mixed $request
     * @return void
     */
    public function answerQuestion(Request $request)
    {
        //update duration
        $grade = Grade::where('exam_id', $request->exam_id)
                ->where('exam_session_id', $request->exam_session_id)
                ->where('student_id', auth()->guard('student')->user()->id)
                ->first();

        $grade->duration = $request->duration;
        $grade->update();

        //get question
        $question = Question::find($request->question_id);
        
        //cek apakah jawaban sudah benar
        if($question->answer == $request->answer) {

            //jawaban benar
            $result = 'Y';
        } else {

            //jawaban salah
            $result = 'N';
        }

        //get answer
        $answer   = Answer::where('exam_id', $request->exam_id)
                    ->where('exam_session_id', $request->exam_session_id)
                    ->where('student_id', auth()->guard('student')->user()->id)
                    ->where('question_id', $request->question_id)
                    ->first();

        //update jawaban
        if($answer) {
            $answer->answer     = $request->answer;
            $answer->is_correct = $result;
            $answer->update();
        }

        return redirect()->back();
    }

    /**
     * endExam
     *
     * @param  mixed $request
     * @return void
     */
    public function endExam(Request $request)
    {
        //count jawaban benar
        $count_correct_answer = Answer::where('exam_id', $request->exam_id)
                            ->where('exam_session_id', $request->exam_session_id)
                            ->where('student_id', auth()->guard('student')->user()->id)
                            ->where('is_correct', 'Y')
                            ->count();

        //count jumlah soal
        $count_question = Question::where('exam_id', $request->exam_id)->count();

        //hitung nilai
        $grade_exam = round($count_correct_answer/$count_question*100, 2);

        //update nilai di table grades
        $grade = Grade::where('exam_id', $request->exam_id)
                ->where('exam_session_id', $request->exam_session_id)
                ->where('student_id', auth()->guard('student')->user()->id)
                ->first();
        
        $grade->end_time        = Carbon::now();
        $grade->total_correct   = $count_correct_answer;
        $grade->grade           = $grade_exam;
        $grade->update();

        //redirect hasil
        return redirect()->route('student.exams.resultExam', $request->exam_group_id);
    }

    /**
     * resultExam
     *
     * @param  mixed $id
     * @return void
     */
    public function resultExam($exam_group_id)
    {
        //get exam group
        $exam_group = ExamGroup::with('exam.lesson', 'exam_session', 'student.classroom')
                ->where('student_id', auth()->guard('student')->user()->id)
                ->where('id', $exam_group_id)
                ->first();

        //get grade / nilai
        $grade = Grade::where('exam_id', $exam_group->exam->id)
                ->where('exam_session_id', $exam_group->exam_session->id)
                ->where('student_id', auth()->guard('student')->user()->id)
                ->first();

        //return with inertia
        return inertia('Student/Exams/Result', [
            'exam_group' => $exam_group,
            'grade'      => $grade,
        ]);
    }
}