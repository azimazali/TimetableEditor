@extends('layouts.template')

@section('content')
@include('timetables.partials.print-styles')

@php
    $exportParams = $isPersonalView
        ? ['mine' => 1]
        : array_filter($filters ?? []);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">{{ $pageTitle ?? 'Timetable Schedule' }}</h2>
        @if (!empty($pageSubtitle))
            <small class="text-muted">{{ $pageSubtitle }}</small>
        @elseif (Auth::user()?->isAdmin() && $viewMode === 'grid')
            <small class="text-muted no-print">Click any empty cell to add a class, or drag a class card to reschedule.</small>
        @endif
    </div>

    <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0 no-print">
        <div class="btn-group mr-2 mb-1 mb-sm-0" role="group" aria-label="View mode">
            <a href="{{ route($baseRoute ?? 'timetables.index', array_merge(request()->query(), ['view' => 'grid'])) }}"
               class="btn btn-sm {{ $viewMode === 'grid' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fas fa-th mr-1"></i> Grid View
            </a>
            <a href="{{ route($baseRoute ?? 'timetables.index', array_merge(request()->query(), ['view' => 'table'])) }}"
               class="btn btn-sm {{ $viewMode === 'table' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fas fa-list mr-1"></i> Table View
            </a>
        </div>

        <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary mr-2 mb-1 mb-sm-0">
            <i class="fas fa-print mr-1"></i> Print / PDF
        </button>

        <a href="{{ route('timetables.export.ics', $exportParams) }}" class="btn btn-sm btn-outline-info mr-2 mb-1 mb-sm-0">
            <i class="fas fa-calendar-plus mr-1"></i> Export .ics
        </a>

        @if (Auth::user()?->isAdmin())
            <a class="btn btn-sm btn-success mb-1 mb-sm-0" href="{{ route('timetables.create') }}">
                <i class="fas fa-plus mr-1"></i> Add New Timetable
            </a>
        @endif
    </div>
</div>

@if (!empty($personalNotice))
    <div class="alert alert-warning">{{ $personalNotice }}</div>
@endif

@if (empty($isPersonalView))
    @include('timetables.partials.filters')
@endif

<div id="grid-feedback-alert" class="alert d-none no-print" role="alert"></div>

@if ($viewMode === 'grid')
    @include('timetables.partials.grid')
@else
    @include('timetables.partials.table')
@endif
@endsection
