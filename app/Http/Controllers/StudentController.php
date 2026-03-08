<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('student-list', compact('students'));
    }

    public function addStudent()
    {
        return view('add-student');
    }

    public function saveStudent(Request $request)
    {
        $ncin = $request->ncin;
        $name = $request->name;
        $email = $request->email;
        $phone = $request->phone;
        $address = $request->address;

        $student = new Student();
        $student->ncin = $ncin;
        $student->name = $name;
        $student->email = $email;
        $student->phone = $phone;
        $student->address = $address;
        $student->save();

        return redirect('/student-list')->with('success', 'Student added successfully!');
    }
}
