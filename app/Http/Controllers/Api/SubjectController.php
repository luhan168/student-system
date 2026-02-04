<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // GET: /api/subjects
    public function index()
    {
        $subjects = Subject::all();

        return response()->json([
            'status' => true,
            'data' => $subjects
        ], 200);
    }

    // POST: /api/subjects
    public function store(Request $request)
    {
        try {
            $subject = Subject::create([
                'SubName' => $request->SubName,
                'SubDesc' => $request->SubDesc,
                'Credit'  => $request->Credit,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Subject created successfully',
                'data' => $subject
            ], 201);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to create subject',
                'error' => $ex->getMessage()
            ], 500);
        }
    }

    // GET: /api/subjects/{id}
    public function show($id)
    {
        $subject = Subject::find($id);

        if (!$subject) {
            return response()->json([
                'status' => false,
                'message' => 'Subject not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $subject
        ], 200);
    }

    // PUT: /api/subjects/{id}
    public function update(Request $request, $id)
    {
        $subject = Subject::find($id);

        if (!$subject) {
            return response()->json([
                'status' => false,
                'message' => 'Subject not found'
            ], 404);
        }

        $subject->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Subject updated successfully',
            'data' => $subject
        ], 200);
    }

    // DELETE: /api/subjects/{id}
    public function destroy($id)
    {
        $subject = Subject::find($id);

        if (!$subject) {
            return response()->json([
                'status' => false,
                'message' => 'Subject not found'
            ], 404);
        }

        $subject->delete();

        return response()->json([
            'status' => true,
            'message' => 'Subject deleted successfully'
        ], 200);
    }
}
