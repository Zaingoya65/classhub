<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\ClassModel;

class AnnouncementController extends Controller
{
    public function index($classId)
    {
        $class = ClassModel::findOrFail($classId);
        $announcements = Announcement::where('class_id', $classId)
            ->with('poster')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('announcements.index', compact('class', 'announcements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Check if user is CR of the class
        $class = ClassModel::findOrFail($request->class_id);
        if ($class->cr_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        Announcement::create([
            'class_id' => $request->class_id,
            'title' => $request->title,
            'content' => $request->content,
            'posted_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Announcement posted successfully!'
        ]);
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        
        // Check if user is CR of the class
        if ($announcement->classModel->cr_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $announcement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Announcement deleted successfully!'
        ]);
    }
}
