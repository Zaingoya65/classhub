<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    public function index($classId)
    {
        $class = ClassModel::findOrFail($classId);
        $notes = Note::where('class_id', $classId)
            ->with('uploader')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('notes.index', compact('class', 'notes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,zip,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('notes/' . $request->class_id, $fileName);

            Note::create([
                'class_id' => $request->class_id,
                'title' => $request->title,
                'description' => $request->description,
                'file_path' => $filePath,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'uploaded_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Note uploaded successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'File upload failed!'
        ], 400);
    }

    public function download($id)
    {
        $note = Note::findOrFail($id);
        
        // Increment download count
        $note->increment('downloads_count');

        return Storage::download($note->file_path, $note->file_name);
    }

    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        
        // Check if user is CR of the class
        if ($note->classModel->cr_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Delete file from storage
        Storage::delete($note->file_path);
        
        $note->delete();

        return response()->json([
            'success' => true,
            'message' => 'Note deleted successfully!'
        ]);
    }
}
