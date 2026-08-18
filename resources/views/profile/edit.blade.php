@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <h2 class="fw-bold mb-1"><i class="bi bi-person-gear"></i> Profile Settings</h2>
        <p class="text-muted mb-0">Manage your account profile information, password security, and account settings.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Update Profile Information -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete User Account -->
            <div class="card shadow-sm border-0 border-danger mb-4">
                <div class="card-body p-4">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection