@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Submissions: {{ $assignment->title }}</h3>
                <p class="text-muted mb-0">Deadline:
                    {{ $assignment->deadline ? $assignment->deadline->format('M d, Y h:i A') : 'No Deadline' }}</p>
            </div>
            <a href="{{ route('assignments.index', $assignment->class_id) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Assignments
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Submitted At</th>
                                <th>Status</th>
                                <th>File</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignment->submissions as $submission)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                                style="width: 32px; height: 32px;">
                                                {{ substr($submission->student->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $submission->student->name }}</div>
                                                <div class="small text-muted">{{ $submission->student->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $submission->created_at->format('M d, h:i A') }}</td>
                                    <td>
                                        @if ($submission->status == 'submitted')
                                            <span class="badge bg-info text-dark">Submitted</span>
                                        @else
                                            <span class="badge bg-success">Graded</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-star"></i> Grade
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        No submissions yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
