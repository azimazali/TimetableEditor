@extends('layouts.template')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">Timetable Schedule</h2>
        @if (Auth::user()?->isAdmin() && $viewMode === 'grid')
            <small class="text-muted">Click any empty cell to add a class, or drag a class card to reschedule.</small>
        @endif
    </div>

    <div class="d-flex align-items-center mt-2 mt-md-0">
        <div class="btn-group mr-2" role="group" aria-label="View mode">
            <a href="{{ route('timetables.index', array_merge(request()->query(), ['view' => 'grid'])) }}"
               class="btn btn-sm {{ $viewMode === 'grid' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fas fa-th mr-1"></i> Grid View
            </a>
            <a href="{{ route('timetables.index', array_merge(request()->query(), ['view' => 'table'])) }}"
               class="btn btn-sm {{ $viewMode === 'table' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fas fa-list mr-1"></i> Table View
            </a>
        </div>

        @if (Auth::user()?->isAdmin())
            <a class="btn btn-sm btn-success" href="{{ route('timetables.create') }}">
                <i class="fas fa-plus mr-1"></i> Add New Timetable
            </a>
        @endif
    </div>
</div>

<div id="grid-feedback-alert" class="alert d-none" role="alert"></div>

@if ($viewMode === 'grid')
    @include('timetables.partials.grid')
@else
    @include('timetables.partials.table')
@endif
@endsection
