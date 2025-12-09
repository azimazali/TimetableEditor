@section('content')

<div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>List of Halls</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('halls.create') }}"> Add New Hall</a>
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
            <th>Lecture Hall Name</th>
            <th>Lecture Hall Place</th>
            <th width="180px">Created On</th>
            <th width="280px">Action</th>
        </tr>
        @foreach ($halls as $s)
        <tr>
            <td>{{ $s->id }}</td>
            <td>{{ $s->lecture_hall_name }}</td>
            <td>{{ $s->lecture_hall_place }}</td>
            <td>{{ $s->created_at }}</td>
            <td>
                <form action="{{ route('halls.destroy',$s->id) }}" method="POST">
   
                    <a href="{{ route('halls.show',$s->id) }}" class="btn btn-info">
                        <img src="{{ asset('admin/dist/img/eye.png') }}" alt="Show" style="width: 20px; height: 20px;">
                    </a>
    
                    <a class="btn btn-primary" href="{{ route('halls.edit',$s->id) }}">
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