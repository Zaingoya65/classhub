@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">{{ $class->name }} - Notes</h3>
                <p class="text-muted mb-0">{{ $class->description }}</p>
            </div>
            @if (auth()->user()->role == 'cr' && $class->cr_id == auth()->id())
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#uploadNoteModal">
                    <i class="fas fa-upload"></i> Upload Note
                </button>
            @endif
        </div>

        <div class="row">
            @forelse($notes as $note)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <i
                                    class="fas fa-file-{{ $note->file_type == 'pdf' ? 'pdf' : ($note->file_type == 'zip' ? 'archive' : 'alt') }} fa-2x text-warning"></i>
                                @if (auth()->user()->role == 'cr' && $class->cr_id == auth()->id())
                                    <button class="btn btn-sm btn-outline-danger delete-note"
                                        data-note-id="{{ $note->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                            <h6 class="fw-bold">{{ $note->title }}</h6>
                            <p class="small text-muted">{{ Str::limit($note->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-secondary">{{ strtoupper($note->file_type) }}</span>
                                <small class="text-muted">{{ number_format($note->file_size / 1024, 2) }} KB</small>
                            </div>
                            <div class="mt-2 small text-muted">
                                <i class="fas fa-download"></i> {{ $note->downloads_count }} downloads
                            </div>
                            <a href="{{ route('notes.download', $note->id) }}" class="btn btn-primary btn-sm w-100 mt-2">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">No notes uploaded yet</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Upload Note Modal -->
    <div class="modal fade" id="uploadNoteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Note</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadNoteForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $class->id }}">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">File (PDF, DOC, PPT, ZIP, Images - Max 10MB)</label>
                            <input type="file" class="form-control" name="file" required
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.jpg,.jpeg,.png">
                        </div>
                    </form>
                    <div id="uploadMessage" class="alert" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-warning" id="uploadBtn">Upload</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('uploadBtn')?.addEventListener('click', function() {
            const form = document.getElementById('uploadNoteForm');
            const formData = new FormData(form);
            const msg = document.getElementById('uploadMessage');

            fetch('{{ route('notes.upload') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    msg.style.display = 'block';
                    if (data.success) {
                        msg.className = 'alert alert-success';
                        msg.textContent = data.message;
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        msg.className = 'alert alert-danger';
                        msg.textContent = data.message;
                    }
                });
        });

        document.querySelectorAll('.delete-note').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Delete this note?')) {
                    fetch(`/notes/${this.dataset.noteId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) location.reload();
                        });
                }
            });
        });
    </script>
@endsection
