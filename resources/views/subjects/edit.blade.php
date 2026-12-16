@extends('layouts.template')
   
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Edit Subjects</h2>
            </div>
        </div>
    </div>
   
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
  
    <form action="{{ route('subjects.update',$subject->id) }}" method="POST">
        @csrf
        @method('PUT')
   
         <div class="row">
            <input type="hidden" name="id" value="{{ $subject->id }}"> <br/>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Subject Code:</strong>
                    <input type="text" name="subject_code" value="{{ $subject->subject_code }}" class="form-control" placeholder="Subject Code">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Subject Name:</strong>
                    <input type="text" class="form-control" name="subject_name" value="{{ $subject->subject_name }}" placeholder="Subject Name"></input>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Assigned Lecturer (Account):</strong>
                    <select name="lecturer_id" class="form-control">
                        <option value="">-- None / Custom Name Below --</option>
                        @foreach ($lecturers as $id => $name)
                            <option value="{{ $id }}" {{ old('lecturer_id', $subject->lecturer_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Lecturer Name (if no account):</strong>
                    <input type="text" class="form-control" name="lecturer_name" value="{{ old('lecturer_name', $subject->lecturer_name) }}" placeholder="Lecturer Name">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12 text-center">
              <button type="submit" class="btn btn-primary">Submit</button>
                <a class="btn btn-primary" href="{{ route('subjects.index') }}"> Back</a>
            </div>
        </div>
   
    </form>
@endsection