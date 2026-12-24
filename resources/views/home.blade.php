@extends('layouts.template')

@section('content')
  <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert" id="login-success-alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (Auth::user()->isAdmin())
                    <div class="row">
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ $studentsCount }}</h3>
                                    <p>Users</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-person-stalker"></i>
                                </div>
                                <a href="{{ route('students.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ $groupsCount }}</h3>
                                    <p>Groups</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-ios-people"></i>
                                </div>
                                <a href="{{ route('groups.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ $subjectsCount }}</h3>
                                    <p>Subjects</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-ios-book"></i>
                                </div>
                                <a href="{{ route('subjects.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>{{ $hallsCount }}</h3>
                                    <p>Halls</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-ios-home"></i>
                                </div>
                                <a href="{{ route('halls.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <!-- ./col -->
                    </div>
                    @else
                    <div class="alert alert-info mb-3">
                        Welcome, <strong>{{ Auth::user()->name }}</strong> ({{ ucfirst(Auth::user()->role) }}).
                        <a href="{{ route('timetables.mine') }}" class="alert-link ml-2">My Timetable &rarr;</a>
                        <a href="{{ route('timetables.index') }}" class="alert-link ml-3">All Timetables &rarr;</a>
                    </div>
                    @endif

                    <div class="card card-outline card-primary mt-3 mb-0">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">
                                <i class="far fa-clock mr-1"></i> Today's Classes ({{ $todayName }})
                            </h3>
                            <a href="{{ route('timetables.mine') }}" class="btn btn-xs btn-outline-primary">
                                Open My Timetable
                            </a>
                        </div>
                        <div class="card-body p-0">
                            @if ($todayClasses->isEmpty())
                                <p class="text-muted text-center my-3 mb-3">No classes scheduled for {{ $todayName }}.</p>
                            @else
                                <table class="table table-sm table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>Time</th>
                                            <th>Subject</th>
                                            <th>Hall</th>
                                            <th>Group</th>
                                            <th>Lecturer</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($todayClasses as $class)
                                            <tr>
                                                <td>{{ substr($class->time_from, 0, 5) }}–{{ substr($class->time_to, 0, 5) }}</td>
                                                <td><strong>{{ $class->subject?->subject_code }}</strong> — {{ $class->subject?->subject_name }}</td>
                                                <td>{{ $class->hall?->lecture_hall_name }}</td>
                                                <td>{{ $class->group?->name }}</td>
                                                <td>{{ $class->subject?->lecturer_display_name }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alert = document.getElementById('login-success-alert');
        if (alert) {
            setTimeout(() => {
                alert.style.display = 'none';
            }, 3000);
        }
    });
</script>
@endpush
@endsection
