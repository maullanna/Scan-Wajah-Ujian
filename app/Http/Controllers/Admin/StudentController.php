<?php

namespace App\Http\Controllers\Admin;

use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Imports\StudentsImport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::when(request()->q, function($students) {
            $students = $students->where('name', 'like', '%'. request()->q . '%');
        })->with('classroom')->latest()->paginate(5);

        $students->appends(['q' => request()->q]);

        return inertia('Admin/Students/Index', [
            'students' => $students,
        ]);
    }

    public function create()
    {
        $classrooms = Classroom::all();

        return inertia('Admin/Students/Create', [
            'classrooms' => $classrooms,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:students,email',
            'gender'        => 'required|string',
            'school_origin' => 'nullable|string|max:255',
            'password'      => 'required|confirmed',
            'classroom_id'  => 'required'
        ]);

        Student::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'gender'        => $request->gender,
            'school_origin' => $request->school_origin,
            'password'      => Hash::make($request->password),
            'classroom_id'  => $request->classroom_id
        ]);

        return redirect()->route('admin.students.index');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classrooms = Classroom::all();

        return inertia('Admin/Students/Edit', [
            'student' => $student,
            'classrooms' => $classrooms,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:students,email,' . $student->id,
            'gender'        => 'required|string',
            'school_origin' => 'nullable|string|max:255',
            'classroom_id'  => 'required',
            'password'      => 'nullable|confirmed'
        ]);

        $data = [
            'name'          => $request->name,
            'email'         => $request->email,
            'gender'        => $request->gender,
            'school_origin' => $request->school_origin,
            'classroom_id'  => $request->classroom_id
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $student->update($data);

        return redirect()->route('admin.students.index');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.students.index');
    }

    public function import()
    {
        return inertia('Admin/Students/Import');
    }

    public function storeImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);

        Excel::import(new StudentsImport(), $request->file('file'));

        return redirect()->route('admin.students.index');
    }
}
