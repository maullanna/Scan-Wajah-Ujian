<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GradesExport implements FromCollection, WithMapping, WithHeadings
{    
    /**
     * grade
     *
     * @var mixed
     */
    protected $grades;
    
    /**
     * __construct
     *
     * @param  mixed $grade
     * @return void
     */
    public function __construct($grades) {
        $this->grades = $grades;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->grades;
    }

    public function map($grades) : array {
        return [
            $grades->student->name,
            $grades->student->school_origin,
            $grades->grade,
            $grades->exam->title,
            $grades->exam_session->title,
            $grades->exam->classroom->title,
            $grades->exam->lesson->title,
        ] ;
    }
 
    public function headings() : array {
        return [
           'Nama Siswa',
           'Asal Sekolah',
           'Nilai',
           'Ujian',
           'Sesi',
           'Kelas',
           'Pelajaran'
           
        ] ;
    }
}