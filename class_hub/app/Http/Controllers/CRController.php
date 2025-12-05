<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\ClassJoinRequest;

class CRController extends Controller
{
    public function index()
    {
        $cr = auth()->user();
        $classes = $cr->classes;
        $pendingRequests = ClassJoinRequest::whereIn('class_id', $classes->pluck('id'))
            ->where('status', 'pending')
            ->with(['student', 'classModel'])
            ->get();
        
        return view('cr.dashboard', compact('classes', 'pendingRequests'));
    }

    public function createClass(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $class = ClassModel::create([
            'cr_id' => auth()->id(),
            'name' => $request->name,
            'class_code' => ClassModel::generateClassCode(),
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'class' => $class,
            'message' => 'Class created successfully!'
        ]);
    }

    public function approveRequest($id)
    {
        $request = ClassJoinRequest::findOrFail($id);
        
        // Verify that the class belongs to the CR
        if ($request->classModel->cr_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->update(['status' => 'approved']);

        return response()->json([
            'success' => true,
            'message' => 'Request approved successfully!'
        ]);
    }

    public function rejectRequest($id)
    {
        $request = ClassJoinRequest::findOrFail($id);
        
        // Verify that the class belongs to the CR
        if ($request->classModel->cr_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->update(['status' => 'rejected']);

        return response()->json([
            'success' => true,
            'message' => 'Request rejected successfully!'
        ]);
    }

    public function notes()
    {
        $classes = auth()->user()->classes;
        return view('cr.notes', compact('classes'));
    }

    public function assignments()
    {
        $classes = auth()->user()->classes;
        return view('cr.assignments', compact('classes'));
    }

    public function announcements()
    {
        $classes = auth()->user()->classes;
        return view('cr.announcements', compact('classes'));
    }

    public function members()
    {
        $classes = auth()->user()->classes()->with('joinRequests.student')->get();
        return view('cr.members', compact('classes'));
    }

    public function discussions()
    {
        $classes = auth()->user()->classes;
        return view('cr.discussions', compact('classes'));
    }

    public function polls()
    {
        $classes = auth()->user()->classes;
        return view('cr.polls', compact('classes'));
    }

    public function removeStudent(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'student_id' => 'required|exists:users,id',
        ]);

        $class = ClassModel::findOrFail($request->class_id);
        
        if ($class->cr_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Remove the join request (effectively removing the student)
        $joinRequest = ClassJoinRequest::where('class_id', $class->id)
            ->where('student_id', $request->student_id)
            ->first();

        if ($joinRequest) {
            $joinRequest->delete();
            return response()->json(['success' => true, 'message' => 'Student removed successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Student not found in this class'], 404);
    }
}
