@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4 text-warning fw-bold"><i class="fas fa-users"></i> Class Members</h2>

        <div class="row">
            @forelse($classes as $class)
                <div class="col-12 mb-4">
                    <div class="card shadow-sm border-warning">
                        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">{{ $class->name }}</h5>
                            <span class="badge bg-dark">{{ $class->joinRequests->where('status', 'approved')->count() }}
                                Students</span>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Joined Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($class->joinRequests->where('status', 'approved') as $request)
                                            <tr id="student-row-{{ $request->student->id }}">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                                            style="width: 32px; height: 32px;">
                                                            {{ substr($request->student->name, 0, 1) }}
                                                        </div>
                                                        <span class="fw-bold">{{ $request->student->name }}</span>
                                                    </div>
                                                </td>
                                                <td>{{ $request->student->email }}</td>
                                                <td>{{ $request->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-danger remove-student"
                                                        data-class-id="{{ $class->id }}"
                                                        data-student-id="{{ $request->student->id }}">
                                                        <i class="fas fa-user-minus"></i> Remove
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-3 text-muted">
                                                    No students joined yet.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        You haven't created any classes yet.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.querySelectorAll('.remove-student').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Are you sure you want to remove this student from the class?')) {
                    const classId = this.dataset.classId;
                    const studentId = this.dataset.studentId;
                    const row = document.getElementById(`student-row-${studentId}`);

                    fetch('{{ route('cr.members.remove') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                class_id: classId,
                                student_id: studentId
                            })
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                row.remove();
                                // Optional: Update count badge
                            } else {
                                alert(data.message || 'Error removing student');
                            }
                        });
                }
            });
        });
    </script>
@endsection
