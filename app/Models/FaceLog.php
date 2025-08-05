<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaceLog extends Model
{
    protected $fillable = [
        'peserta_id',
        'match',
        'distance',
        'capture_path',
        'ref_path',
        'type'
    ];

    protected $casts = [
        'match' => 'boolean',
        'distance' => 'decimal:4'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'peserta_id');
    }
}
