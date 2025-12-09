@section('content')

<div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>List of Groups</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('groups.create') }}"> Add New Group</a>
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
            <th>Part</th>
            <th width="180px">Created at</th>
            <th width="280px">Action</th>
        </tr>
        @foreach ($groups as $s)
        <tr>
            <td>{{ $s->id }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->part }}</td>
            <td>{{ $s->created_at }}</td>
            <td>
                <form action="{{ route('groups.destroy',$s->id) }}" method="POST">
   
                    <a href="{{ route('groups.show',$s->id) }}" class="btn btn-info">
                        <img src="{{ asset('admin/dist/img/eye.png') }}" alt="Show" style="width: 20px; height: 20px;">
                    </a>
    
                    <a class="btn btn-primary" href="{{ route('groups.edit',$s->id) }}">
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