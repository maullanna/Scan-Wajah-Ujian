<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasFactory;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'classroom_id',
        'email',
        'name',
        'password',
        'school_origin',
        'gender',
        'foto_url',
        'foto_ref',
        'sedang_ujian',
        'mismatch_count',
        'pmb_id'
    ];

    /**
     * classroom
     *
     * @return void
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function faceLogs()
    {
        return $this->hasMany(FaceLog::class, 'peserta_id');
    }

    public function pauseUjian()
    {
        $this->update([
            'sedang_ujian' => false
        ]);
    }

    public function ambilFotoWebcam()
    {
        // Method untuk capture foto dari webcam
        // Ini akan diimplementasikan di frontend
        return 'captures/' . time() . '_' . $this->id . '.jpg';
    }
}
