<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\ClassJoinRequest;

class StudentController extends Controller
{
    public function index()
    {
        $student = auth()->user();
        $joinRequests = $student->joinRequests()->with('classModel.cr')->get();
        
        return view('student.dashboard', compact('joinRequests'));
    }

    public function joinClass(Request $request)
    {
        $request->validate([
            'class_code' => 'required|string|size:6',
        ]);

        $class = ClassModel::where('class_code', $request->class_code)->first();

        if (!$class) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid class code!'
            ], 404);
        }

        // Check if student already has a request for this class
        $existingRequest = ClassJoinRequest::where('class_id', $class->id)
            ->where('student_id', auth()->id())
            ->first();

        if ($existingRequest) {
            return response()->json([
                'success' => false,
                'message' => 'You have already submitted a request for this class!'
            ], 400);
        }

        $joinRequest = ClassJoinRequest::create([
            'class_id' => $class->id,
            'student_id' => auth()->id(),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Join request submitted successfully!',
            'request' => $joinRequest->load('classModel.cr')
        ]);
    }

    public function classes()
    {
        $joinRequests = auth()->user()->joinRequests()->with('classModel.cr')->get();
        return view('student.classes', compact('joinRequests'));
    }

    public function notes()
    {
        // Get approved classes
        $approvedClassIds = auth()->user()->joinRequests()
            ->where('status', 'approved')
            ->pluck('class_id');
            
        $classes = ClassModel::whereIn('id', $approvedClassIds)->get();
        
        return view('student.notes', compact('classes'));
    }

    public function assignments()
    {
        // Get approved classes
        $approvedClassIds = auth()->user()->joinRequests()
            ->where('status', 'approved')
            ->pluck('class_id');
            
        $classes = ClassModel::whereIn('id', $approvedClassIds)->get();

        return view('student.assignments', compact('classes'));
    }

    public function announcements()
    {
        // Get approved classes
        $approvedClassIds = auth()->user()->joinRequests()
            ->where('status', 'approved')
            ->pluck('class_id');
            
        $classes = ClassModel::whereIn('id', $approvedClassIds)->get();

        return view('student.announcements', compact('classes'));
    }

    public function discussions()
    {
        // Get approved classes
        $approvedClassIds = auth()->user()->joinRequests()
            ->where('status', 'approved')
            ->pluck('class_id');
            
        $classes = ClassModel::whereIn('id', $approvedClassIds)->get();

        return view('student.discussions', compact('classes'));
    }

    public function polls()
    {
        // Get approved classes
        $approvedClassIds = auth()->user()->joinRequests()
            ->where('status', 'approved')
            ->pluck('class_id');
            
        $classes = ClassModel::whereIn('id', $approvedClassIds)->get();

        return view('student.polls', compact('classes'));
    }
}
