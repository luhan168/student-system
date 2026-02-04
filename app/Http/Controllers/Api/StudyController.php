<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Study;
use Illuminate\Http\Request;

class StudyController extends Controller
{
    // GET: /api/studies
    public function index()
    {
        $studies = Study::all();

        return response()->json([
            'status' => true,
            'data' => $studies
        ], 200);
    }

    // POST: /api/studies
    public function store(Request $request)
    {
        try {
            $study = Study::create([
                'StuID'        => $request->StuID,
                'SubID'        => $request->SubID,
                'TotalMidterm' => $request->TotalMidterm,
                'FinalScore'   => $request->FinalScore,
                'Remark'       => $request->Remark,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Study created successfully',
                'data' => $study
            ], 201);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to create study',
                'error' => $ex->getMessage()
            ], 500);
        }
    }

    // GET: /api/studies/{id}
    public function show($id)
    {
        // Note: The primary key for Study is composite (StuID, SubID),
        // so a simple find($id) might not work as expected
        // depending on what 'id' represents.
        // This implementation assumes 'id' can be handled by Eloquent's find,
        // which might not be the case for composite keys without adjustments.
        $study = Study::find($id);

        if (!$study) {
            return response()->json([
                'status' => false,
                'message' => 'Study not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $study
        ], 200);
    }

    // PUT: /api/studies/{id}
    public function update(Request $request, $id)
    {
        $study = Study::find($id);

        if (!$study) {
            return response()->json([
                'status' => false,
                'message' => 'Study not found'
            ], 404);
        }

        $study->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Study updated successfully',
            'data' => $study
        ], 200);
    }

    // DELETE: /api/studies/{id}
    public function destroy($id)
    {
        $study = Study::find($id);

        if (!$study) {
            return response()->json([
                'status' => false,
                'message' => 'Study not found'
            ], 404);
        }

        $study->delete();

        return response()->json([
            'status' => true,
            'message' => 'Study deleted successfully'
        ], 200);
    }
}
