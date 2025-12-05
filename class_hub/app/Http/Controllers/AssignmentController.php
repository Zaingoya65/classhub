<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\ClassModel;
use App\Models\Submission;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    // CR: List assignments for a class
    public function index($classId)
    {
        $class = ClassModel::findOrFail($classId);
        $assignments = Assignment::where('class_id', $classId)
            ->orderBy('deadline', 'asc')
            ->get();
            
        return view('assignments.index', compact('class', 'assignments'));
    }

    // CR: Store new assignment
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
            'file' => 'nullable|file|max:10240', // 10MB max
        ]);

        $class = ClassModel::findOrFail($request->class_id);
        if ($class->cr_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments/' . $class->id, $filename);
        }

        Assignment::create([
            'class_id' => $request->class_id,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'file_path' => $filePath,
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Assignment created successfully!'
        ]);
    }

    // Student: Submit assignment
    public function submit(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'file' => 'required|file|max:10240',
        ]);

        $assignment = Assignment::findOrFail($request->assignment_id);
        
        // Check if already submitted
        $existingSubmission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', auth()->id())
            ->first();

        if ($existingSubmission) {
            return response()->json(['success' => false, 'message' => 'Already submitted!'], 400);
        }

        $file = $request->file('file');
        $filename = time() . '_' . auth()->user()->name . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('submissions/' . $assignment->id, $filename);

        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => auth()->id(),
            'file_path' => $filePath,
            'status' => 'submitted'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Assignment submitted successfully!'
        ]);
    }

    // CR: View submissions for an assignment
    public function viewSubmissions($id)
    {
        $assignment = Assignment::with(['submissions.student', 'classModel'])->findOrFail($id);
        
        if ($assignment->classModel->cr_id !== auth()->id()) {
            abort(403);
        }

        return view('assignments.submissions', compact('assignment'));
    }
}
