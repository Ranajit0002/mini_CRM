<section>
    <header class="mb-4">
        <p class="text-muted small mb-0">
            Update your account's profile information and primary email address.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <!-- Name Input -->
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Full Name</label>
            <input 
                id="name" 
                name="name" 
                type="text" 
                class="form-control @error('name') is-invalid @enderror" 
                value="{{ old('name', optional($user)->name) }}" 
                required 
                autofocus 
                autocomplete="name"
            >
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Email Input -->
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <input 
                id="email" 
                name="email" 
                type="email" 
                class="form-control @error('email') is-invalid @enderror" 
                value="{{ old('email', optional($user)->email) }}" 
                required 
                autocomplete="username"
            >
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning mt-3 mb-0 py-2 small" role="alert">
                    <span>Your email address is unverified.</span>
                    <button form="send-verification" type="submit" class="btn btn-link btn-sm p-0 text-decoration-underline ms-1 align-baseline">
                        Click here to re-send the verification email.
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <div class="mt-2 text-success fw-semibold">
                            A new verification link has been sent to your email address.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-dark">
                <i class="bi bi-save me-1"></i> Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success small fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Saved successfully.
                </span>
            @endif
        </div>
    </form>
</section>