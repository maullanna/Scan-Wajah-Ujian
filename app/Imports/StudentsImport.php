<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Student([
            'email'         => $row['email'],
            'name'          => $row['name'],
            'password'      => $row['password'], // SUDAH DALAM BENTUK HASH, TIDAK PERLU Hash::make
            'gender'        => $row['gender'],
            'classroom_id'  => (int) $row['classroom_id'],
            'school_origin' => $row['school_origin'],     // Tambahkan asal sekolah
        ]);
    }

    /**
     * rules
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email'         => 'required|email|unique:students,email',
            'name'          => 'required|string',
            'password'      => 'required|string|min:6',
            'gender'        => 'required|in:L,P',
            'classroom_id'  => 'required|integer|exists:classrooms,id',
            'school_origin' => 'nullable|string',          // Aturan validasi asal sekolah (boleh kosong)
        ];
    }
}
