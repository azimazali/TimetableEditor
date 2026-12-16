@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Student Timetable</h2>
            </div>
            <div class="pull-right">
                @if (Auth::user()?->isAdmin())
                    <a class="btn btn-success" href="{{ route('timetables.create') }}"> Add New Timetable</a>
                @endif
            </div>
        </div>
    </div>
   
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Day</th>
            <th>Subject</th>
            <th>Hall</th>
            <th>Group</th>
            <th>Time From</th>
            <th>Time To</th>
            <th width="280px">Action</th>
        </tr>


        @foreach ($timetables as $t)
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->day->day_name}}</td>
            <td>{{ $t->subject->subject_code }} - {{ $t->subject->subject_name  }}</td>
            <td>{{ $t->hall->lecture_hall_name}} </td>
            <td>{{ $t->group->name}} </td>
            <td>{{ substr($t->time_from ?? '', 0, 5) }}</td>
            <td>{{ substr($t->time_to ?? '', 0, 5) }}</td>
            <td>
                <a href="{{ route('timetables.show',$t->id) }}" class="btn btn-info">
                    <img src="{{ asset('admin/dist/img/eye.png') }}" alt="Show" style="width: 20px; height: 20px;">
                </a>
                @if (Auth::user()?->isAdmin())
                    <a class="btn btn-primary" href="{{ route('timetables.edit',$t->id) }}">
                        <img src="{{ asset('admin/dist/img/pencil.png') }}" alt="Edit" style="width: 20px; height: 20px;">
                    </a>
                    <form action="{{ route('timetables.destroy',$t->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <img src="{{ asset('admin/dist/img/trash.png') }}" alt="Delete" style="width: 20px; height: 20px;">
                        </button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </table>
@endsection