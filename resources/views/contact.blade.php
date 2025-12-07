@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3 text-center">
            <!-- Owner Picture -->
            <img src="{{ asset('admin/dist/img/ownerPicture.jpg') }}" class="img-fluid rounded-circle mb-3" alt="Owner Picture" style="width: 150px; height: 150px;">
            <h3>Azim Azali</h3>
            <p>Email: <a href="mailto:azimazali2000@gmail.com">azimazali2000@gmail.com</a></p>
            <p>GitHub: <a href="https://github.com/azimazali" target="_blank">github.com/azimazali</a></p>
            <p>LinkedIn: <a href="https://www.linkedin.com/in/azim-azali" target="_blank">linkedin.com/in/azim-azali</a></p>
        </div>
    </div>
</div>
@endsection
