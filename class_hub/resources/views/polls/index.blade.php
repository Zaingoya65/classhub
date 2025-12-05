@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">{{ $class->name }} - Polls</h3>
                <p class="text-muted mb-0">{{ $class->description }}</p>
            </div>
            @if (auth()->user()->role == 'cr' && $class->cr_id == auth()->id())
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPollModal">
                    <i class="fas fa-plus"></i> Create Poll
                </button>
            @endif
        </div>

        <div class="row">
            <div class="col-md-8 mx-auto">
                @forelse($polls as $poll)
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title fw-bold mb-1">{{ $poll->question }}</h5>
                                    <p class="text-muted small mb-0">
                                        Created by {{ $poll->creator->name }} • {{ $poll->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                @if (auth()->user()->role == 'cr' && $class->cr_id == auth()->id())
                                    <button class="btn btn-sm btn-outline-danger delete-poll" data-id="{{ $poll->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>

                            @php
                                $userVote = $poll->votes->where('user_id', auth()->id())->first();
                                $totalVotes = $poll->votes->count();
                            @endphp

                            @if ($userVote || (auth()->user()->role == 'cr' && $class->cr_id == auth()->id()))
                                <!-- Results View -->
                                <div class="poll-results">
                                    @foreach ($poll->options as $option)
                                        @php
                                            $percentage =
                                                $totalVotes > 0 ? ($option->votes->count() / $totalVotes) * 100 : 0;
                                            $isVoted = $userVote && $userVote->poll_option_id == $option->id;
                                        @endphp
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="{{ $isVoted ? 'fw-bold text-primary' : '' }}">
                                                    {{ $option->option_text }}
                                                    @if ($isVoted)
                                                        <i class="fas fa-check-circle ms-1"></i>
                                                    @endif
                                                </span>
                                                <span class="text-muted small">{{ $option->votes->count() }} votes
                                                    ({{ round($percentage) }}%)</span>
                                            </div>
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar {{ $isVoted ? 'bg-primary' : 'bg-secondary' }}"
                                                    role="progressbar" style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="text-muted small mt-2">Total votes: {{ $totalVotes }}</div>
                                </div>
                            @else
                                <!-- Voting View -->
                                <form class="vote-form">
                                    @csrf
                                    <input type="hidden" name="poll_id" value="{{ $poll->id }}">
                                    <div class="list-group mb-3">
                                        @foreach ($poll->options as $option)
                                            <label
                                                class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
                                                <input class="form-check-input me-3" type="radio" name="option_id"
                                                    value="{{ $option->id }}" required>
                                                {{ $option->option_text }}
                                            </label>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-outline-primary w-100 vote-btn">Vote</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-poll fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No polls active at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Create Poll Modal -->
    <div class="modal fade" id="createPollModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Poll</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createPollForm">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $class->id }}">
                        <div class="mb-3">
                            <label class="form-label">Question</label>
                            <input type="text" class="form-control" name="question" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Options</label>
                            <div id="pollOptions">
                                <input type="text" class="form-control mb-2" name="options[]" placeholder="Option 1"
                                    required>
                                <input type="text" class="form-control mb-2" name="options[]" placeholder="Option 2"
                                    required>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="addOptionBtn">
                                <i class="fas fa-plus"></i> Add Option
                            </button>
                        </div>
                    </form>
                    <div id="pollMessage" class="alert" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="createPollBtn">Create Poll</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('addOptionBtn')?.addEventListener('click', function() {
            const div = document.createElement('div');
            const count = document.querySelectorAll('input[name="options[]"]').length + 1;
            const input = document.createElement('input');
            input.type = 'text';
            input.className = 'form-control mb-2';
            input.name = 'options[]';
            input.placeholder = 'Option ' + count;
            input.required = true;
            document.getElementById('pollOptions').appendChild(input);
        });

        document.getElementById('createPollBtn')?.addEventListener('click', function() {
            const form = document.getElementById('createPollForm');
            const formData = new FormData(form);
            const msg = document.getElementById('pollMessage');

            fetch('{{ route('polls.store') }}', {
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

        document.querySelectorAll('.vote-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const formData = new FormData(form);

                fetch('{{ route('polls.vote') }}', {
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
                            alert(data.message);
                        }
                    });
            });
        });

        document.querySelectorAll('.delete-poll').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Delete this poll?')) {
                    fetch(`/polls/${this.dataset.id}`, {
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
