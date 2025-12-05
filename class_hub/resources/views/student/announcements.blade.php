@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4 fw-bold"><i class="fas fa-bullhorn"></i> Class Announcements</h2>

        <div class="row">
            @forelse($classes as $class)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-primary">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $class->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($class->description, 100) }}</p>
                            <div class="d-grid">
                                <a href="{{ route('announcements.index', $class->id) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-bullhorn"></i> View Announcements
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        No approved classes found. Join a class to view announcements.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
