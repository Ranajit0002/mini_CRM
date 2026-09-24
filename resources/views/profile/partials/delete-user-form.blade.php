<section>
    <header class="mb-3">
        <p class="text-muted small mb-0">
            Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
        </p>
    </header>

    <!-- Trigger Button -->
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
        <i class="bi bi-trash me-1"></i> Delete Account
    </button>

    <!-- Bootstrap Modal -->
    <div 
        class="modal fade @if($errors->userDeletion->isNotEmpty()) show d-block @endif" 
        id="confirmUserDeletionModal" 
        tabindex="-1" 
        aria-labelledby="confirmUserDeletionModalLabel" 
        aria-hidden="@if($errors->userDeletion->isNotEmpty()) false @else true @endif"
        @if($errors->userDeletion->isNotEmpty()) style="background-color: rgba(0,0,0,0.5);" @endif
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title fw-bold" id="confirmUserDeletionModalLabel">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirm Account Deletion
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="text-secondary small mb-3">
                            Are you sure you want to delete your account? Once deleted, all resources and data will be permanently removed. Please enter your password to confirm.
                        </p>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input 
                                id="password" 
                                name="password" 
                                type="password" 
                                class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif" 
                                placeholder="Enter your current password"
                                required
                            >
                            @if($errors->userDeletion->has('password'))
                                <div class="invalid-feedback">
                                    {{ $errors->userDeletion->first('password') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i> Permanently Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>