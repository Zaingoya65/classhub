@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4 fw-bold">Student Dashboard</h2>
                <p class="text-muted">Welcome back, {{ auth()->user()->name }}!</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8">
                {{-- Join Class Section --}}
                <div class="card shadow-sm mb-4 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-door-open"></i> Join a Class</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Enter the 6-character class code provided by your CR</p>
                        <form id="joinClassForm">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-lg text-uppercase" id="classCode"
                                        name="class_code" placeholder="ABC123" maxlength="6" required
                                        style="letter-spacing: 5px; font-weight: bold; text-align: center;">
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-paper-plane"></i> Join
                                    </button>
                                </div>
                            </div>
                        </form>
                        <div id="joinMessage" class="mt-3" style="display: none;"></div>
                    </div>
                </div>

                {{-- My Join Requests --}}
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-list-check"></i> My Join Requests</h5>
                    </div>
                    <div class="card-body" id="requestsContainer">
                        @if ($joinRequests->count() == 0)
                            <p class="text-muted text-center">You haven't joined any classes yet</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Class Name</th>
                                            <th>CR Name</th>
                                            <th>Status</th>
                                            <th>Requested</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="requestTableBody">
                                        @foreach ($joinRequests as $request)
                                            <tr>
                                                <td>{{ $request->classModel->name }}</td>
                                                <td>{{ $request->classModel->cr->name }}</td>
                                                <td>
                                                    @if ($request->status == 'pending')
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-clock"></i> Pending
                                                        </span>
                                                    @elseif($request->status == 'approved')
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check-circle"></i> Approved
                                                        </span>
                                                    @else
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-times-circle"></i> Rejected
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-muted small">{{ $request->created_at->diffForHumans() }}
                                                </td>
                                                <td>
                                                    @if ($request->status == 'approved')
                                                        <a href="{{ route('notes.index', $request->class_id) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-file-alt"></i> Notes
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Quick Access</h5>
                        <div class="d-grid gap-2">
                            @php
                                $approvedClass = $joinRequests->where('status', 'approved')->first();
                            @endphp
                            @if ($approvedClass)
                                <a href="{{ route('notes.index', $approvedClass->class_id) }}"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-file-alt"></i> Notes
                                </a>
                            @endif
                            <a href="#" class="btn btn-outline-primary btn-sm"><i class="fas fa-tasks"></i> My
                                Assignments</a>
                            <a href="#" class="btn btn-outline-primary btn-sm"><i class="fas fa-bullhorn"></i>
                                Announcements</a>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-info">
                    <div class="card-body">
                        <h6 class="text-info"><i class="fas fa-info-circle"></i> How to Join</h6>
                        <ol class="small mb-0">
                            <li>Get the 6-character code from your CR</li>
                            <li>Enter it in the "Join a Class" box</li>
                            <li>Wait for CR approval</li>
                            <li>Check status below</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const joinClassForm = document.getElementById('joinClassForm');
            const classCodeInput = document.getElementById('classCode');
            const joinMessageDiv = document.getElementById('joinMessage');

            // Auto uppercase and limit to 6 characters
            classCodeInput.addEventListener('input', function() {
                this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').substring(0, 6);
            });

            joinClassForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);

                fetch('{{ route('student.join.class') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                ?.content || '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        joinMessageDiv.style.display = 'block';

                        if (data.success) {
                            joinMessageDiv.className = 'alert alert-success mt-3';
                            joinMessageDiv.innerHTML = `
                    <i class="fas fa-check-circle"></i> ${data.message}
                    <br><small>Waiting for CR approval...</small>
                `;
                            classCodeInput.value = '';

                            // Reload page after 2 seconds to show the new request
                            setTimeout(() => location.reload(), 2000);
                        } else {
                            joinMessageDiv.className = 'alert alert-danger mt-3';
                            joinMessageDiv.innerHTML =
                                `<i class="fas fa-exclamation-circle"></i> ${data.message}`;
                        }
                    })
                    .catch(error => {
                        joinMessageDiv.style.display = 'block';
                        joinMessageDiv.className = 'alert alert-danger mt-3';
                        joinMessageDiv.innerHTML =
                            '<i class="fas fa-exclamation-triangle"></i> An error occurred. Please try again.';
                        console.error('Error:', error);
                    });
            });

            // Auto-refresh request status every 30 seconds
            setInterval(function() {
                location.reload();
            }, 30000);
        });
    </script>

    <style>
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .card {
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        #classCode {
            font-family: 'Courier New', monospace;
        }
    </style>
@endsection
