<table class="table table-bordered bg-white">
    <tr>
        <th>No</th>
        <th>Day</th>
        <th>Subject</th>
        <th>Hall</th>
        <th>Group</th>
        <th>Time From</th>
        <th>Time To</th>
        <th width="200px">Action</th>
    </tr>

    @forelse ($timetables as $t)
    <tr>
        <td>{{ $t->id }}</td>
        <td>{{ $t->day?->day_name }}</td>
        <td>{{ $t->subject?->subject_code }} - {{ $t->subject?->subject_name }}</td>
        <td>{{ $t->hall?->lecture_hall_name }}</td>
        <td>{{ $t->group?->name }}</td>
        <td>{{ substr($t->time_from ?? '', 0, 5) }}</td>
        <td>{{ substr($t->time_to ?? '', 0, 5) }}</td>
        <td>
            <a href="{{ route('timetables.show', $t->id) }}" class="btn btn-info btn-sm">
                <img src="{{ asset('admin/dist/img/eye.png') }}" alt="Show" style="width: 18px; height: 18px;">
            </a>
            @if (Auth::user()?->isAdmin())
                <a class="btn btn-primary btn-sm" href="{{ route('timetables.edit', $t->id) }}">
                    <img src="{{ asset('admin/dist/img/pencil.png') }}" alt="Edit" style="width: 18px; height: 18px;">
                </a>
                <form action="{{ route('timetables.destroy', $t->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <img src="{{ asset('admin/dist/img/trash.png') }}" alt="Delete" style="width: 18px; height: 18px;">
                    </button>
                </form>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8" class="text-center text-muted">No timetable entries found.</td>
    </tr>
    @endforelse
</table>
