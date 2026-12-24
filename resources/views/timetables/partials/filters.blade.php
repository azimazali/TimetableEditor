@php
    $hasActiveFilter = collect($filters)->filter()->isNotEmpty();
@endphp

<form method="GET" action="{{ route('timetables.index') }}" class="card card-body py-2 px-3 mb-3 no-print">
    <input type="hidden" name="view" value="{{ $viewMode }}">
    <div class="form-row align-items-end">
        <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
            <label class="small font-weight-bold mb-1">Group</label>
            <select name="group_id" class="form-control form-control-sm">
                <option value="">All Groups</option>
                @foreach ($filterOptions['groups'] as $group)
                    <option value="{{ $group->id }}" {{ (string) ($filters['group_id'] ?? '') === (string) $group->id ? 'selected' : '' }}>
                        {{ $group->name }} ({{ $group->part }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
            <label class="small font-weight-bold mb-1">Hall</label>
            <select name="hall_id" class="form-control form-control-sm">
                <option value="">All Halls</option>
                @foreach ($filterOptions['halls'] as $hall)
                    <option value="{{ $hall->id }}" {{ (string) ($filters['hall_id'] ?? '') === (string) $hall->id ? 'selected' : '' }}>
                        {{ $hall->lecture_hall_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
            <label class="small font-weight-bold mb-1">Lecturer</label>
            <select name="lecturer_id" class="form-control form-control-sm">
                <option value="">All Lecturers</option>
                @foreach ($filterOptions['lecturers'] as $lecturer)
                    <option value="{{ $lecturer->id }}" {{ (string) ($filters['lecturer_id'] ?? '') === (string) $lecturer->id ? 'selected' : '' }}>
                        {{ $lecturer->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
            <label class="small font-weight-bold mb-1">Subject</label>
            <select name="subject_id" class="form-control form-control-sm">
                <option value="">All Subjects</option>
                @foreach ($filterOptions['subjects'] as $subject)
                    <option value="{{ $subject->id }}" {{ (string) ($filters['subject_id'] ?? '') === (string) $subject->id ? 'selected' : '' }}>
                        {{ $subject->subject_code }} — {{ $subject->subject_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 col-sm-12 d-flex">
            <button type="submit" class="btn btn-sm btn-primary mr-1 flex-fill">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>
            @if ($hasActiveFilter)
                <a href="{{ route('timetables.index', ['view' => $viewMode]) }}" class="btn btn-sm btn-outline-secondary">
                    Reset
                </a>
            @endif
        </div>
    </div>
</form>
