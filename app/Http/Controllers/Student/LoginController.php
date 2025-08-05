<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use App\Services\PmbApiService;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Try to authenticate existing student
        if (Auth::guard('student')->attempt($credentials)) {
            return redirect()->intended('/student/dashboard');
        }

        // Jika gagal login → cek PMB API dengan password default
        if ($credentials['password'] === '123456') {
            $pmbStudent = $this->checkPmbStudent($credentials['email']);
            
            if ($pmbStudent) {
                // Buat akun baru di CBT dengan password default
                $student = $this->autoRegisterPmbStudent($pmbStudent);
                
                if ($student) {
                    // Login dengan password default
                    if (Auth::guard('student')->attempt($credentials)) {
                        return redirect()->intended('/student/dashboard')
                            ->with('success', 'Akun dibuat otomatis dari data PMB. Password default: 123456. Harap segera ganti password Anda.');
                    }
                }
            }
        }

        return back()->withErrors([
            'email' => 'Email tidak ditemukan di CBT atau PMB, atau password salah.',
        ]);
    }

    private function checkPmbStudent($email)
    {
        try {
            $pmbService = new PmbApiService();
            return $pmbService->getPesertaByEmail($email);
        } catch (\Exception $e) {
            \Log::error('PMB API error: ' . $e->getMessage());
            return null;
        }
    }

    private function autoRegisterPmbStudent($pmbStudent)
    {
        try {
            // Check if student already exists
            $existingStudent = Student::where('email', $pmbStudent['email'])->first();
            
            if ($existingStudent) {
                return $existingStudent;
            }

            // Create new student dengan password default
            $student = Student::create([
                'email' => $pmbStudent['email'],
                'name' => $pmbStudent['nama'] ?? 'Unknown',
                'password' => Hash::make('123456'), // Password default
                'school_origin' => 'PMB Auto-Registration',
                'gender' => !empty($pmbStudent['jenis_kelamin']) ? $pmbStudent['jenis_kelamin'] : 'L',
                'foto_url' => $pmbStudent['foto_url'] ?? null,
                'foto_ref' => $pmbStudent['foto_url'] ?? null, // Foto referensi dari PMB
                'pmb_id' => $pmbStudent['id'] ?? null,
                'classroom_id' => 1, // Default classroom
            ]);

            \Log::info("Auto-registered PMB student: {$pmbStudent['email']} with default password");
            return $student;

        } catch (\Exception $e) {
            \Log::error("Auto-registration failed for {$pmbStudent['email']}: " . $e->getMessage());
            return null;
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/student/login');
    }
}
