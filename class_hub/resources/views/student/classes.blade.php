@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4 fw-bold"><i class="fas fa-chalkboard"></i> My Classes</h2>

        <div class="row">
            @forelse($joinRequests as $request)
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title fw-bold">{{ $request->classModel->name }}</h5>
                                    <p class="text-muted mb-1">CR: {{ $request->classModel->cr->name }}</p>
                                    <p class="small text-muted">{{ $request->classModel->description }}</p>
                                </div>
                                <div>
                                    @if ($request->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($request->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">You haven't joined any classes yet.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
