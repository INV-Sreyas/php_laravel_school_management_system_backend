<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return response()->json($students);
    }

    /*
    this to list all of the students under the logged in teacher
    */

    public function myStudents()
    {
        // Get currently logged-in teacher's ID
        $teacherId = Auth::id(); // assumes teacher ID is the authenticated user's ID

        // Fetch all students assigned to this teacher
        $students = Student::where('teacher_id', $teacherId)->get();

        return response()->json($students);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'email'             => 'required|email|unique:students,email',
            'phone_number'      => 'required|string|max:20',
            'roll_number'       => 'required|string|max:50|unique:students,roll_number',
            'class'             => 'required|string|max:255',
            'date_of_birth'     => 'required|date',
            'admission_date'    => 'required|date',
            'status'            => ['required', Rule::in(['active', 'inactive'])],
            'assigned_teacher_id' => 'required|integer',
            'user_id'           => 'required|integer',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student created successfully',
            'student' => $student
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'first_name'        => 'sometimes|required|string|max:255',
            'last_name'         => 'sometimes|required|string|max:255',
            'email'             => [
                'sometimes', 'required', 'email',
                Rule::unique('students')->ignore($student->id)
            ],
            'phone_number'      => 'sometimes|required|string|max:20',
            'roll_number'       => [
                'sometimes', 'required', 'string', 'max:50',
                Rule::unique('students')->ignore($student->id)
            ],
            'class'             => 'sometimes|required|string|max:255',
            'date_of_birth'     => 'sometimes|required|date',
            'admission_date'    => 'sometimes|required|date',
            'status'            => ['sometimes', 'required', Rule::in(['active', 'inactive'])],
            'assigned_teacher_id' => 'sometimes|required|integer',
            'user_id'           => 'sometimes|required|integer',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student updated successfully',
            'student' => $student
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }
}
