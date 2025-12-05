@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">{{ $class->name }} - Announcements</h3>
                <p class="text-muted mb-0">{{ $class->description }}</p>
            </div>
            @if (auth()->user()->role == 'cr' && $class->cr_id == auth()->id())
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
                    <i class="fas fa-bullhorn"></i> Post Announcement
                </button>
            @endif
        </div>

        <div class="row">
            <div class="col-md-8 mx-auto">
                @forelse($announcements as $announcement)
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 40px; height: 40px;">
                                    <span class="fw-bold">{{ substr($announcement->poster->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $announcement->poster->name }}</h6>
                                    <small class="text-muted">{{ $announcement->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            @if (auth()->user()->role == 'cr' && $class->cr_id == auth()->id())
                                <button class="btn btn-sm btn-outline-danger delete-announcement"
                                    data-id="{{ $announcement->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $announcement->title }}</h5>
                            <p class="card-text" style="white-space: pre-line;">{{ $announcement->content }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No announcements yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Create Announcement Modal -->
    <div class="modal fade" id="createAnnouncementModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Post Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createAnnouncementForm">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $class->id }}">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" name="content" rows="5" required></textarea>
                        </div>
                    </form>
                    <div id="announcementMessage" class="alert" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-warning" id="postAnnouncementBtn">Post</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('postAnnouncementBtn')?.addEventListener('click', function() {
            const form = document.getElementById('createAnnouncementForm');
            const formData = new FormData(form);
            const msg = document.getElementById('announcementMessage');

            fetch('{{ route('announcements.store') }}', {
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

        document.querySelectorAll('.delete-announcement').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Delete this announcement?')) {
                    fetch(`/announcements/${this.dataset.id}`, {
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
