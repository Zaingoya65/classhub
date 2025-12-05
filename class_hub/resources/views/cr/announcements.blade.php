@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4 text-warning fw-bold"><i class="fas fa-bullhorn"></i> Manage Announcements</h2>

        <div class="row">
            @forelse($classes as $class)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-warning">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $class->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($class->description, 100) }}</p>
                            <div class="d-grid">
                                <a href="{{ route('announcements.index', $class->id) }}" class="btn btn-outline-warning">
                                    <i class="fas fa-bullhorn"></i> Manage Announcements
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        You haven't created any classes yet. <a href="{{ route('cr.dashboard') }}">Create a class</a> to
                        start posting announcements.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
