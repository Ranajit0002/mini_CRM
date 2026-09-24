<section>
    <header class="mb-4">
        <p class="text-muted small mb-0">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div class="mb-3">
            <label for="update_password_current_password" class="form-label fw-semibold">Current Password</label>
            <input 
                id="update_password_current_password" 
                name="current_password" 
                type="password" 
                class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" 
                autocomplete="current-password"
            >
            @if($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('current_password') }}
                </div>
            @endif
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label for="update_password_password" class="form-label fw-semibold">New Password</label>
            <input 
                id="update_password_password" 
                name="password" 
                type="password" 
                class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" 
                autocomplete="new-password"
            >
            @if($errors->updatePassword->has('password'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('password') }}
                </div>
            @endif
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">Confirm Password</label>
            <input 
                id="update_password_password_confirmation" 
                name="password_confirmation" 
                type="password" 
                class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" 
                autocomplete="new-password"
            >
            @if($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">
                    {{ $errors->updatePassword->first('password_confirmation') }}
                </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-dark">
                <i class="bi bi-shield-check me-1"></i> Update Password
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success small fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Saved successfully.
                </span>
            @endif
        </div>
    </form>
</section>