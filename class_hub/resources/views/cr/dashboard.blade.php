@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4 text-warning fw-bold">Class Representative Dashboard</h2>
                <p class="text-muted">Welcome back, {{ auth()->user()->name }}!</p>
            </div>
        </div>

        @if ($classes->count() == 0)
            {{-- Show only class creation form when no classes exist --}}
            <div class="row mt-4">
                <div class="col-md-6 mx-auto">
                    <div class="card shadow-sm border-warning">
                        <div class="card-body">
                            <h5 class="card-title text-warning"><i class="fas fa-plus-circle"></i> Create Your First Class
                            </h5>
                            <p class="text-muted small">Start by creating a class to manage students</p>
                            <form id="createClassForm">
                                @csrf
                                <div class="mb-3">
                                    <label for="className" class="form-label">Class Name</label>
                                    <input type="text" class="form-control" id="className" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="classDescription" class="form-label">Description (Optional)</label>
                                    <textarea class="form-control" id="classDescription" name="description" rows="3"></textarea>
                                </div>
                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="fas fa-magic"></i> Generate Class Code
                                </button>
                            </form>
                            <div id="classCreatedMessage" class="alert alert-success mt-3" style="display: none;">
                                <h6 class="fw-bold">Class Created Successfully!</h6>
                                <p class="mb-1">Your class code is:</p>
                                <h3 class="text-center fw-bold text-success" id="generatedCode"></h3>
                                <p class="small text-muted">Share this code with students to join your class</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Show full dashboard when classes exist --}}
            <div class="row mt-4">
                <div class="col-md-8">
                    {{-- My Classes Section --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-chalkboard"></i> My Classes</h5>
                        </div>
                        <div class="card-body">
                            @foreach ($classes as $class)
                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold">{{ $class->name }}</h6>
                                            <p class="text-muted small mb-1">{{ $class->description ?? 'No description' }}
                                            </p>
                                            <p class="mb-0">
                                                <span class="badge bg-success">Code: {{ $class->class_code }}</span>
                                                <span class="text-muted small">Created:
                                                    {{ $class->created_at->diffForHumans() }}</span>
                                            </p>
                                        </div>
                                        <div class="ms-2">
                                            <a href="{{ route('notes.index', $class->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-file-alt"></i> Notes
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                data-bs-target="#createClassModal">
                                <i class="fas fa-plus"></i> Create Another Class
                            </button>
                        </div>
                    </div>

                    {{-- Join Requests Section --}}
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-user-clock"></i> Pending Join Requests</h5>
                        </div>
                        <div class="card-body" id="joinRequestsContainer">
                            @if ($pendingRequests->count() == 0)
                                <p class="text-muted text-center">No pending requests</p>
                            @else
                                @foreach ($pendingRequests as $request)
                                    <div class="border-bottom pb-3 mb-3 request-item" id="request-{{ $request->id }}">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="fw-bold mb-1">{{ $request->student->name }}</h6>
                                                <p class="text-muted small mb-1">
                                                    <i class="fas fa-envelope"></i> {{ $request->student->email }}
                                                </p>
                                                <p class="mb-0">
                                                    <span class="badge bg-info">{{ $request->classModel->name }}</span>
                                                </p>
                                            </div>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-success btn-sm approve-btn"
                                                    data-request-id="{{ $request->id }}">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm reject-btn"
                                                    data-request-id="{{ $request->id }}">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title text-warning">Quick Actions</h5>
                            <div class="d-grid gap-2">
                                @if ($classes->count() > 0)
                                    <a href="{{ route('notes.index', $classes->first()->id) }}"
                                        class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-file-alt"></i> Manage Notes
                                    </a>
                                @endif
                                <a href="{{ route('cr.announcements') }}" class="btn btn-outline-warning btn-sm"><i
                                        class="fas fa-bullhorn"></i> Announcements</a>
                                <a href="{{ route('cr.members') }}" class="btn btn-outline-warning btn-sm"><i
                                        class="fas fa-users"></i> Members</a>
                                <a href="#" class="btn btn-outline-warning btn-sm"><i
                                        class="fas fa-chart-line"></i> Analytics</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Modal for creating additional classes --}}
    <div class="modal fade" id="createClassModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createClassFormModal">
                        @csrf
                        <div class="mb-3">
                            <label for="classNameModal" class="form-label">Class Name</label>
                            <input type="text" class="form-control" id="classNameModal" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="classDescriptionModal" class="form-label">Description</label>
                            <textarea class="form-control" id="classDescriptionModal" name="description" rows="3"></textarea>
                        </div>
                    </form>
                    <div id="modalClassCreatedMessage" class="alert alert-success" style="display: none;">
                        <h6 class="fw-bold">Class Created!</h6>
                        <p class="mb-1">Your class code is:</p>
                        <h3 class="text-center fw-bold text-success" id="modalGeneratedCode"></h3>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-warning" id="modalCreateClassBtn">Create Class</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle initial class creation form
            const createClassForm = document.getElementById('createClassForm');
            if (createClassForm) {
                createClassForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    createClass(new FormData(this), 'classCreatedMessage', 'generatedCode', true);
                });
            }

            // Handle modal class creation form
            document.getElementById('modalCreateClassBtn')?.addEventListener('click', function() {
                const form = document.getElementById('createClassFormModal');
                createClass(new FormData(form), 'modalClassCreatedMessage', 'modalGeneratedCode', false);
            });

            // Approve/Reject request buttons
            document.querySelectorAll('.approve-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    handleRequest(this.dataset.requestId, 'approve');
                });
            });

            document.querySelectorAll('.reject-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    handleRequest(this.dataset.requestId, 'reject');
                });
            });
        });

        function createClass(formData, messageId, codeId, shouldReload) {
            fetch('{{ route('cr.class.create') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ||
                            '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById(messageId).style.display = 'block';
                        document.getElementById(codeId).textContent = data.class.class_code;

                        if (shouldReload) {
                            setTimeout(() => location.reload(), 2000);
                        } else {
                            setTimeout(() => location.reload(), 2000);
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function handleRequest(requestId, action) {
            const url = action === 'approve' ?
                `/cr/join-requests/${requestId}/approve` :
                `/cr/join-requests/${requestId}/reject`;

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ||
                            '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('request-' + requestId).remove();

                        const container = document.getElementById('joinRequestsContainer');
                        if (container.querySelectorAll('.request-item').length === 0) {
                            container.innerHTML = '<p class="text-muted text-center">No pending requests</p>';
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    </script>

    <style>
        .btn-group .btn {
            border-radius: 0.25rem;
        }

        .request-item {
            transition: all 0.3s ease;
        }

        .request-item:hover {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }

        .card {
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }
    </style>
@endsection
