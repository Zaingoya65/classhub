@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="mb-3">
            <a href="{{ route('discussions.index', $discussion->class_id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Discussions
            </a>
        </div>

        <div class="row">
            <div class="col-md-9 mx-auto">
                <!-- Main Discussion Post -->
                <div class="card shadow-sm mb-4 border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 48px; height: 48px;">
                                    {{ substr($discussion->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="card-title fw-bold mb-0">{{ $discussion->title }}</h4>
                                    <p class="text-muted small mb-0">
                                        Posted by {{ $discussion->user->name }} •
                                        {{ $discussion->created_at->format('M d, Y h:i A') }}
                                    </p>
                                </div>
                            </div>
                            @if ($discussion->is_solved)
                                <span class="badge bg-success p-2"><i class="fas fa-check"></i> Solved</span>
                            @elseif(auth()->user()->role == 'cr' && $discussion->classModel->cr_id == auth()->id())
                                <button class="btn btn-outline-success btn-sm mark-solved" data-id="{{ $discussion->id }}">
                                    <i class="fas fa-check"></i> Mark as Solved
                                </button>
                            @endif
                        </div>
                        <p class="card-text fs-5">{{ $discussion->content }}</p>
                    </div>
                </div>

                <h5 class="mb-3 fw-bold"><i class="fas fa-reply"></i> Replies ({{ $discussion->replies->count() }})</h5>

                <!-- Replies List -->
                @foreach ($discussion->replies as $reply)
                    <div class="card shadow-sm mb-3">
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                        style="width: 32px; height: 32px;">
                                        {{ substr($reply->user->name, 0, 1) }}
                                    </div>
                                    <span class="fw-bold me-2">{{ $reply->user->name }}</span>
                                    <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                                </div>
                                @if ($reply->user->role == 'cr')
                                    <span class="badge bg-warning text-dark">CR</span>
                                @endif
                            </div>
                            <p class="card-text ms-5">{{ $reply->content }}</p>
                        </div>
                    </div>
                @endforeach

                <!-- Reply Form -->
                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Post a Reply</h6>
                        <form id="replyForm">
                            @csrf
                            <input type="hidden" name="discussion_id" value="{{ $discussion->id }}">
                            <div class="mb-3">
                                <textarea class="form-control" name="content" rows="3" placeholder="Write your reply here..." required></textarea>
                            </div>
                            <button type="button" class="btn btn-primary" id="postReplyBtn">
                                <i class="fas fa-paper-plane"></i> Post Reply
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('postReplyBtn')?.addEventListener('click', function() {
            const form = document.getElementById('replyForm');
            const formData = new FormData(form);

            fetch('{{ route('discussions.reply') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error posting reply');
                    }
                });
        });

        document.querySelector('.mark-solved')?.addEventListener('click', function() {
            if (confirm('Mark this discussion as solved?')) {
                fetch(`/discussions/${this.dataset.id}/solve`, {
                        method: 'POST',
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
    </script>
@endsection
