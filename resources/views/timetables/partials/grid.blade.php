@php
    $isAdmin = Auth::user()?->isAdmin();
    $palette = [
        ['bg' => '#e8f4fd', 'border' => '#007bff', 'text' => '#004085'],
        ['bg' => '#e9f7ef', 'border' => '#28a745', 'text' => '#155724'],
        ['bg' => '#fff8e1', 'border' => '#ffc107', 'text' => '#856404'],
        ['bg' => '#f3e8ff', 'border' => '#6f42c1', 'text' => '#3d1c7a'],
        ['bg' => '#fdecea', 'border' => '#dc3545', 'text' => '#721c24'],
        ['bg' => '#e0f7fa', 'border' => '#17a2b8', 'text' => '#0c5460'],
    ];

    // Group entries by [day_id][start_hour]
    $gridMap = [];
    foreach ($timetables as $entry) {
        $startHour = (int) substr($entry->time_from ?? '08:00', 0, 2);
        $gridMap[$entry->day_id][$startHour][] = $entry;
    }
@endphp

<style>
    .timetable-grid-wrapper {
        overflow-x: auto;
        background: #fff;
        border-radius: 6px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    .timetable-grid {
        width: 100%;
        min-width: 780px;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .timetable-grid th {
        background: #343a40;
        color: #fff;
        text-align: center;
        padding: 10px 8px;
        font-weight: 600;
        border: 1px solid #454d55;
    }
    .timetable-grid th.time-col {
        width: 82px;
    }
    .timetable-grid td {
        border: 1px solid #dee2e6;
        vertical-align: top;
        padding: 6px;
        height: 76px;
        position: relative;
        transition: background-color 0.15s ease;
    }
    .timetable-grid td.time-label {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 0.85rem;
        color: #495057;
        text-align: center;
        vertical-align: middle;
    }
    .timetable-grid td.drop-cell.drag-over {
        background-color: #d4edda !important;
        outline: 2px dashed #28a745;
        outline-offset: -3px;
    }
    .slot-add-link {
        position: absolute;
        top: 4px;
        right: 6px;
        font-size: 0.75rem;
        color: #adb5bd;
        opacity: 0;
        transition: opacity 0.15s ease, color 0.15s ease;
    }
    .timetable-grid td.drop-cell:hover .slot-add-link {
        opacity: 1;
    }
    .slot-add-link:hover {
        color: #28a745;
        text-decoration: none;
    }
    .class-card {
        border-left: 4px solid #007bff;
        border-radius: 4px;
        padding: 6px 8px;
        margin-bottom: 5px;
        font-size: 0.8rem;
        line-height: 1.3;
        box-shadow: 0 1px 2px rgba(0,0,0,0.06);
    }
    .class-card[draggable="true"] {
        cursor: grab;
    }
    .class-card.dragging {
        opacity: 0.5;
    }
    .class-card-title {
        font-weight: 700;
        margin-bottom: 2px;
    }
    .class-card-meta {
        font-size: 0.75rem;
        opacity: 0.9;
    }
    .class-card-actions {
        margin-top: 4px;
        display: flex;
        gap: 6px;
    }
    .class-card-actions a {
        font-size: 0.72rem;
    }
</style>

<div class="timetable-grid-wrapper">
    <table class="timetable-grid">
        <thead>
            <tr>
                <th class="time-col">Time</th>
                @foreach ($days as $day)
                    <th>{{ $day->day_name }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($hours as $hour)
                @php
                    $slotStart = sprintf('%02d:00', $hour);
                    $slotEnd = sprintf('%02d:00', min(23, $hour + 1));
                @endphp
                <tr>
                    <td class="time-label">{{ $slotStart }}</td>
                    @foreach ($days as $day)
                        @php
                            $entries = $gridMap[$day->id][$hour] ?? [];
                        @endphp
                        <td class="drop-cell"
                            data-day-id="{{ $day->id }}"
                            data-time-from="{{ $slotStart }}">
                            @if ($isAdmin)
                                <a class="slot-add-link"
                                   title="Add class on {{ $day->day_name }} at {{ $slotStart }}"
                                   href="{{ route('timetables.create', ['day_id' => $day->id, 'time_from' => $slotStart, 'time_to' => $slotEnd]) }}">
                                    <i class="fas fa-plus-circle"></i>
                                </a>
                            @endif

                            @foreach ($entries as $entry)
                                @php
                                    $color = $palette[($entry->subject_id ?? 0) % count($palette)];
                                    $from = substr($entry->time_from ?? '', 0, 5);
                                    $to = substr($entry->time_to ?? '', 0, 5);
                                @endphp
                                <div class="class-card"
                                     @if ($isAdmin) draggable="true" data-move-url="{{ route('timetables.move', $entry->id) }}" @endif
                                     data-timetable-id="{{ $entry->id }}"
                                     style="background-color: {{ $color['bg'] }}; border-left-color: {{ $color['border'] }}; color: {{ $color['text'] }};">
                                    <div class="class-card-title">
                                        {{ $entry->subject?->subject_code }} — {{ $entry->subject?->subject_name }}
                                    </div>
                                    <div class="class-card-meta">
                                        <i class="far fa-clock"></i> {{ $from }}–{{ $to }}
                                        &bull; <i class="fas fa-door-open"></i> {{ $entry->hall?->lecture_hall_name }}
                                    </div>
                                    <div class="class-card-meta">
                                        <i class="fas fa-users"></i> {{ $entry->group?->name }}
                                        @if ($entry->subject?->lecturer_display_name && $entry->subject?->lecturer_display_name !== '—')
                                            &bull; {{ $entry->subject->lecturer_display_name }}
                                        @endif
                                    </div>
                                    <div class="class-card-actions">
                                        <a href="{{ route('timetables.show', $entry->id) }}" class="text-info">View</a>
                                        @if ($isAdmin)
                                            <a href="{{ route('timetables.edit', $entry->id) }}" class="text-primary">Edit</a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if ($isAdmin)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const feedbackEl = document.getElementById('grid-feedback-alert');
    const csrfToken = @json(csrf_token());
    let draggedCard = null;

    function showFeedback(type, message) {
        if (!feedbackEl) return;
        feedbackEl.className = `alert alert-${type}`;
        feedbackEl.textContent = message;
    }

    document.querySelectorAll('.class-card[draggable="true"]').forEach(card => {
        card.addEventListener('dragstart', function (e) {
            draggedCard = card;
            card.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', card.dataset.timetableId);
        });

        card.addEventListener('dragend', function () {
            card.classList.remove('dragging');
            draggedCard = null;
            document.querySelectorAll('.drop-cell.drag-over').forEach(c => c.classList.remove('drag-over'));
        });
    });

    document.querySelectorAll('.drop-cell').forEach(cell => {
        cell.addEventListener('dragover', function (e) {
            if (!draggedCard) return;
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            cell.classList.add('drag-over');
        });

        cell.addEventListener('dragleave', function () {
            cell.classList.remove('drag-over');
        });

        cell.addEventListener('drop', async function (e) {
            e.preventDefault();
            cell.classList.remove('drag-over');
            if (!draggedCard) return;

            const moveUrl = draggedCard.dataset.moveUrl;
            const dayId = cell.dataset.dayId;
            const timeFrom = cell.dataset.timeFrom;

            try {
                const response = await fetch(moveUrl, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        day_id: dayId,
                        time_from: timeFrom,
                    }),
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    showFeedback('success', data.message || 'Timetable rescheduled successfully.');
                    window.location.reload();
                } else {
                    showFeedback('danger', data.message || 'Unable to reschedule due to a clash.');
                }
            } catch (err) {
                showFeedback('danger', 'Network error while rescheduling timetable.');
            }
        });
    });
});
</script>
@endpush
@endif
