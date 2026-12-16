@section('content')

<div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>List of Subjects</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('subjects.create') }}"> Add New Subject</a>
            </div>
        </div>
    </div>
   
    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
   
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Subject Code</th>
            <th>Subject Name</th>
            <th>Lecturer's Name</th>
            <th>Joined On</th>
            <th width="280px">Action</th>
        </tr>
        @foreach ($subjects as $s)
        <tr>
            <td>{{ $s->id }}</td>
            <td>{{ $s->subject_code }}</td>
            <td>{{ $s->subject_name }}</td>
            <td>{{ $s->lecturer_display_name }}</td>
            <td>{{ $s->created_at }}</td>
            <td>
                <form action="{{ route('subjects.destroy',$s->id) }}" method="POST">
   
                    <a href="{{ route('subjects.show',$s->id) }}" class="btn btn-info">
                        <img src="{{ asset('admin/dist/img/eye.png') }}" alt="Show" style="width: 20px; height: 20px;">
                    </a>
    
                    <a class="btn btn-primary" href="{{ route('subjects.edit',$s->id) }}">
                        <img src="{{ asset('admin/dist/img/pencil.png') }}" alt="Edit" style="width: 20px; height: 20px;">
                    </a>
   
                    @csrf
                    @method('DELETE')
      
                    <button type="submit" class="btn btn-danger">
                        <img src="{{ asset('admin/dist/img/trash.png') }}" alt="Delete" style="width: 20px; height: 20px;">
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection