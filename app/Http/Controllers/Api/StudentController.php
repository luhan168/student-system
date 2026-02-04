<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;


class StudentController extends Controller
{
    // 1️⃣ GET: /api/students
    public function index()
    {
        $students = Student::all();

        return response()->json([
            'status' => true,
            'data' => $students
        ], 200);
    }

    // 2️⃣ POST: /api/students
    public function store(Request $request)
    {
        try {
            // Default photo
            $photoPath = 'students/student_default.png';

            // Upload photo if exists
            if ($request->hasFile('Photo')) {
                $photoPath = $request->file('Photo')->store('students', 'public');
            }

            // Create student
            $student = Student::create([
                'StuName' => $request->StuName,
                'Gender'  => $request->Gender,
                'DOB'     => $request->DOB,
                'POB'     => $request->POB,
                'Address' => $request->Address,
                'Phone'   => $request->Phone,
                'Email'   => $request->Email,
                'Photo'   => $photoPath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Student created successfully',
                'data' => $student
            ], 201);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create student',
                'error' => $ex->getMessage()
            ], 500);
        }
    }



    // 3️⃣ GET: /api/students/{id}
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $student
        ], 200);
    }

    // 4️⃣ PUT: /api/students/{id}
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found'
            ], 404);
        }



        $student->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Student updated successfully',
            'data' => $student
        ], 200);
    }

    // 5️⃣ DELETE: /api/students/{id}
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status' => true,
            'message' => 'Student deleted successfully'
        ], 200);
    }
}
