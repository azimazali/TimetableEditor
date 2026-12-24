@extends('layouts.template')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0"><i class="fas fa-cog mr-2"></i>Profile Settings</h2>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">Back to Dashboard</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> Please fix the following issues:
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Left Column: Profile Picture -->
                <div class="col-md-4 mb-3">
                    <div class="card card-primary card-outline h-100">
                        <div class="card-body text-center">
                            <img id="profile-picture-preview"
                                 src="{{ $user->profile_picture_url }}"
                                 alt="{{ $user->name }}"
                                 class="img-circle elevation-2 mb-3"
                                 style="width: 120px; height: 120px; object-fit: cover;">

                            <h5 class="mb-1">{{ $user->name }}</h5>
                            <p class="mb-2">
                                <span class="badge badge-{{ $user->isAdmin() ? 'danger' : ($user->isLecturer() ? 'warning' : 'info') }} text-uppercase">
                                    {{ $user->role }}
                                </span>
                            </p>
                            @if ($user->isStudent() && $user->group)
                                <p class="text-muted small mb-3">
                                    Group: <strong>{{ $user->group->name }} ({{ $user->group->part }})</strong>
                                </p>
                            @endif

                            <div class="form-group text-left mt-3">
                                <label for="profile_picture" class="small font-weight-bold">Change Profile Picture</label>
                                <input type="file"
                                       id="profile_picture"
                                       name="profile_picture"
                                       class="form-control-file"
                                       accept="image/jpeg,image/png,image/webp,image/gif">
                                <small class="form-text text-muted">JPG, PNG, WEBP, or GIF. Max 2 MB.</small>
                            </div>

                            @if ($user->profile_picture)
                                <div class="form-check text-left mt-2">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           id="remove_profile_picture"
                                           name="remove_profile_picture"
                                           value="1">
                                    <label class="form-check-label small text-danger" for="remove_profile_picture">
                                        Remove current picture
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column: Account Info & Password -->
                <div class="col-md-8 mb-3">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Account Information</h3>
                        </div>
                        <div class="card-body">
                            @if (!$user->isAdmin())
                                <div class="alert alert-light border small text-muted py-2 mb-3">
                                    <i class="fas fa-lock mr-1"></i>
                                    Only an administrator can change your name or email address.
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text"
                                       id="name"
                                       @if ($user->isAdmin()) name="name" @else readonly disabled @endif
                                       value="{{ old('name', $user->name) }}"
                                       class="form-control">
                            </div>

                            <div class="form-group mb-0">
                                <label for="email">Email</label>
                                <input type="email"
                                       id="email"
                                       @if ($user->isAdmin()) name="email" @else readonly disabled @endif
                                       value="{{ old('email', $user->email) }}"
                                       class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Change Password</h3>
                        </div>
                        <div class="card-body">
                            <p class="small text-muted mb-3">Leave these fields blank if you do not want to change your password.</p>

                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password"
                                       id="current_password"
                                       name="current_password"
                                       class="form-control"
                                       autocomplete="current-password"
                                       placeholder="Enter current password">
                            </div>

                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control"
                                       autocomplete="new-password"
                                       placeholder="Minimum 8 characters">
                            </div>

                            <div class="form-group mb-0">
                                <label for="password_confirmation">Confirm New Password</label>
                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       class="form-control"
                                       autocomplete="new-password"
                                       placeholder="Re-enter new password">
                            </div>
                        </div>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('profile_picture');
    const previewImg = document.getElementById('profile-picture-preview');
    if (fileInput && previewImg) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
