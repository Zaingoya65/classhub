@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">{{ $class->name }} - Assignments</h3>
                <p class="text-muted mb-0">{{ $class->description }}</p>
            </div>
            @if (auth()->user()->role == 'cr' && $class->cr_id == auth()->id())
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
                    <i class="fas fa-plus"></i> Create Assignment
                </button>
            @endif
        </div>

        <div class="row">
            <div class="col-md-10 mx-auto">
                @forelse($assignments as $assignment)
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title fw-bold">{{ $assignment->title }}</h5>
                                    <p class="text-muted mb-2">{{ $assignment->description }}</p>
                                    @if ($assignment->file_path)
                                        <a href="#" class="btn btn-sm btn-outline-primary mb-2">
                                            <i class="fas fa-paperclip"></i> Download Attachment
                                        </a>
                                    @endif
                                    <p class="small text-danger mb-0">
                                        <i class="fas fa-clock"></i> Deadline:
                                        {{ $assignment->deadline ? $assignment->deadline->format('M d, Y h:i A') : 'No Deadline' }}
                                    </p>
                                </div>
                                <div>
                                    @if (auth()->user()->role == 'cr')
                                        <a href="{{ route('assignments.submissions', $assignment->id) }}"
                                            class="btn btn-outline-dark btn-sm">
                                            <i class="fas fa-users"></i> View Submissions
                                        </a>
                                    @else
                                        @php
                                            $submission = $assignment->submissions
                                                ->where('student_id', auth()->id())
                                                ->first();
                                        @endphp
                                        @if ($submission)
                                            <span class="badge bg-success"><i class="fas fa-check"></i> Submitted</span>
                                        @else
                                            <button class="btn btn-primary btn-sm submit-btn"
                                                data-id="{{ $assignment->id }}" data-bs-toggle="modal"
                                                data-bs-target="#submitAssignmentModal">
                                                <i class="fas fa-upload"></i> Submit
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No assignments yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Create Assignment Modal (CR Only) -->
    @if (auth()->user()->role == 'cr')
        <div class="modal fade" id="createAssignmentModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Assignment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="createAssignmentForm">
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
                                <label class="form-label">Deadline</label>
                                <input type="datetime-local" class="form-control" name="deadline">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Attachment (Optional)</label>
                                <input type="file" class="form-control" name="file">
                            </div>
                        </form>
                        <div id="assignmentMessage" class="alert" style="display:none;"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-warning" id="saveAssignmentBtn">Create</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Submit Assignment Modal (Student Only) -->
    @if (auth()->user()->role == 'student')
        <div class="modal fade" id="submitAssignmentModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Submit Assignment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="submitAssignmentForm">
                            @csrf
                            <input type="hidden" name="assignment_id" id="submitAssignmentId">
                            <div class="mb-3">
                                <label class="form-label">Upload File</label>
                                <input type="file" class="form-control" name="file" required>
                            </div>
                        </form>
                        <div id="submitMessage" class="alert" style="display:none;"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="submitBtn">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        // CR: Create Assignment
        document.getElementById('saveAssignmentBtn')?.addEventListener('click', function() {
            const form = document.getElementById('createAssignmentForm');
            const formData = new FormData(form);
            const msg = document.getElementById('assignmentMessage');

            fetch('{{ route('assignments.store') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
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

        // Student: Submit Assignment
        document.querySelectorAll('.submit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('submitAssignmentId').value = this.dataset.id;
            });
        });

        document.getElementById('submitBtn')?.addEventListener('click', function() {
            const form = document.getElementById('submitAssignmentForm');
            const formData = new FormData(form);
            const msg = document.getElementById('submitMessage');

            fetch('{{ route('assignments.submit') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
