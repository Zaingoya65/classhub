@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4 text-warning fw-bold"><i class="fas fa-comments"></i> Manage Discussions</h2>

        <div class="row">
            @forelse($classes as $class)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-warning">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $class->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($class->description, 100) }}</p>
                            <div class="d-grid">
                                <a href="{{ route('discussions.index', $class->id) }}" class="btn btn-outline-warning">
                                    <i class="fas fa-comments"></i> View Discussions
                                </a>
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
@endsection
