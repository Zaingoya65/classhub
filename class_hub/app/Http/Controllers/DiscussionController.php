<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use App\Models\ClassModel;

class DiscussionController extends Controller
{
    public function index($classId)
    {
        $class = ClassModel::findOrFail($classId);
        $discussions = Discussion::where('class_id', $classId)
            ->with('user')
            ->withCount('replies')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('discussions.index', compact('class', 'discussions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Discussion::create([
            'class_id' => $request->class_id,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json(['success' => true, 'message' => 'Discussion started successfully']);
    }

    public function show($id)
    {
        $discussion = Discussion::with(['user', 'replies.user', 'classModel'])->findOrFail($id);
        return view('discussions.show', compact('discussion'));
    }

    public function reply(Request $request)
    {
        $request->validate([
            'discussion_id' => 'required|exists:discussions,id',
            'content' => 'required|string',
        ]);

        DiscussionReply::create([
            'discussion_id' => $request->discussion_id,
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return response()->json(['success' => true, 'message' => 'Reply posted successfully']);
    }

    public function markSolved($id)
    {
        $discussion = Discussion::findOrFail($id);
        
        // Only CR of the class can mark as solved
        if ($discussion->classModel->cr_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $discussion->update(['is_solved' => true]);

        return response()->json(['success' => true, 'message' => 'Marked as solved']);
    }
}
