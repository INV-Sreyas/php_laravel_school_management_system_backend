<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return response()->json($teachers,200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'phone_number' => 'required|max:12',
            'subject_specialization' => 'required|string|max:255',
            'date_of_joining' => 'required|date',
            'status' => 'required|in:active,inactive',
            'user_id' => 'required|exists:users,id',
        ]);

        Teacher::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Teacher created successfully.',
            'data' => $teacher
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
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            // unique email except current teacher
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone_number' => 'required|digits:10',
            'subject_specialization' => 'required|string|max:255',
            'date_of_joining' => 'required|date',
            'status' => 'required|in:active,inactive',
            'user_id' => 'required|exists:users,id',
        ]);

        $teacher->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Teacher updated successfully.',
            'data' => $teacher
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $teacher->delete();

        return response()->json([
            'success' => true,
            'message' => 'Teacher deleted successfully.'
        ],200);
    }
}
