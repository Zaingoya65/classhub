@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">{{ $class->name }} - Discussions</h3>
                <p class="text-muted mb-0">{{ $class->description }}</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDiscussionModal">
                <i class="fas fa-plus"></i> New Discussion
            </button>
        </div>

        <div class="row">
            <div class="col-md-9 mx-auto">
                @forelse($discussions as $discussion)
                    <div class="card shadow-sm mb-3 hover-shadow transition-all">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-start">
                                    <div class="avatar bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 45px; height: 45px;">
                                        <i class="fas fa-comments fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-title fw-bold mb-1">
                                            <a href="{{ route('discussions.show', $discussion->id) }}"
                                                class="text-decoration-none text-dark stretched-link">
                                                {{ $discussion->title }}
                                            </a>
                                            @if ($discussion->is_solved)
                                                <span class="badge bg-success ms-2"><i class="fas fa-check"></i>
                                                    Solved</span>
                                            @endif
                                        </h5>
                                        <p class="text-muted small mb-0">
                                            Posted by <span class="fw-bold">{{ $discussion->user->name }}</span> •
                                            {{ $discussion->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-center ms-3">
                                    <div class="h4 mb-0 text-primary">{{ $discussion->replies_count }}</div>
                                    <small class="text-muted">Replies</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No discussions yet. Start one now!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Create Discussion Modal -->
    <div class="modal fade" id="createDiscussionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Start New Discussion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createDiscussionForm">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $class->id }}">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" placeholder="What's your question?"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" name="content" rows="5" placeholder="Describe your question in detail..." required></textarea>
                        </div>
                    </form>
                    <div id="discussionMessage" class="alert" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="postDiscussionBtn">Post Discussion</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('postDiscussionBtn')?.addEventListener('click', function() {
            const form = document.getElementById('createDiscussionForm');
            const formData = new FormData(form);
            const msg = document.getElementById('discussionMessage');

            fetch('{{ route('discussions.store') }}', {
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
    </script>
@endsection
