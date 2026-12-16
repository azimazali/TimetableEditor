@section('content')

<div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>List of Students</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('students.create') }}"> Add New Student</a>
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
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Group</th>
            <th>Phone Number</th>
            <th width="280px">Action</th>
        </tr>
        @foreach ($students as $s)
        <tr>
            <td>{{ $s->id }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->email }}</td>
            <td><span class="badge badge-{{ $s->isAdmin() ? 'danger' : ($s->isLecturer() ? 'warning' : 'info') }}">{{ ucfirst($s->role) }}</span></td>
            <td>{{ $s->group ? $s->group->name . ' (' . $s->group->part . ')' : '—' }}</td>
            <td>{{ $s->phone_number }}</td>
            <td>
                <form action="{{ route('students.destroy',$s->id) }}" method="POST">
   
                    <a href="{{ route('students.show',$s->id) }}" class="btn btn-info">
                        <img src="{{ asset('admin/dist/img/eye.png') }}" alt="Show" style="width: 20px; height: 20px;">
                    </a>
    
                    <a class="btn btn-primary" href="{{ route('students.edit',$s->id) }}" >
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