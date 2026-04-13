<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Show form to create
    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        Student::create($request->only('name', 'email', 'age'));
        return redirect('/students');
    }

    public function index()
    {
        $students = Student::all();
        return view('show', compact('students'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('update', compact('student'));
    }

    public function update(Request $request, $id)
    {
        Student::findOrFail($id)->update($request->only('name', 'email', 'age'));
        return redirect('/students');
    }

    public function delete($id)
    {
        $student = Student::findOrFail($id);
        return view('delete', compact('student'));
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return redirect('/students');
    }
}