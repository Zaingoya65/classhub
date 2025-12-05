<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\ClassModel;

class PollController extends Controller
{
    public function index($classId)
    {
        $class = ClassModel::findOrFail($classId);
        $polls = Poll::where('class_id', $classId)
            ->with(['options.votes', 'votes', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('polls.index', compact('class', 'polls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
        ]);

        $poll = Poll::create([
            'class_id' => $request->class_id,
            'created_by' => auth()->id(),
            'question' => $request->question,
        ]);

        foreach ($request->options as $optionText) {
            PollOption::create([
                'poll_id' => $poll->id,
                'option_text' => $optionText,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Poll created successfully']);
    }

    public function vote(Request $request)
    {
        $request->validate([
            'poll_id' => 'required|exists:polls,id',
            'option_id' => 'required|exists:poll_options,id',
        ]);

        // Check if already voted
        $existingVote = PollVote::where('poll_id', $request->poll_id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingVote) {
            return response()->json(['success' => false, 'message' => 'You have already voted!'], 400);
        }

        PollVote::create([
            'poll_id' => $request->poll_id,
            'poll_option_id' => $request->option_id,
            'user_id' => auth()->id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Vote cast successfully']);
    }

    public function destroy($id)
    {
        $poll = Poll::findOrFail($id);
        
        if ($poll->created_by !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $poll->delete();

        return response()->json(['success' => true, 'message' => 'Poll deleted successfully']);
    }
}
