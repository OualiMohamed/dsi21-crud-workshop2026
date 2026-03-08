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
        // Validate the incoming request data
        $request->validate([
            'ncin' => 'required|max:8|unique:students,ncin',
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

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

    public function editStudent($id)
    {
        $student = Student::findOrFail($id);
        return view('edit-student', compact('student'));
    }

    public function updateStudent(Request $request, $id)
    {
        // Validate the incoming request data
        $request->validate([
            'ncin' => 'required|max:8',
            'name' => 'required|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        $student = Student::findOrFail($id);
        $student->ncin = $request->ncin;
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->address = $request->address;
        $student->save();

        return redirect('/student-list')->with('success', 'Student updated successfully!');
    }

    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect('/student-list')->with('success', 'Student deleted successfully!');
    }
}
