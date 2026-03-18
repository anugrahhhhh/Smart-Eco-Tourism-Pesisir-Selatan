@extends('layouts.app')

@section('title', 'My Profile')

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px 12px 0 0;
    }

    .profile-header h4 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0;
    }

    .form-section {
        padding: 2rem 0;
        border-bottom: 1px solid var(--border-color);
    }

    .form-section:last-child {
        border-bottom: none;
    }

    .form-section h5 {
        color: var(--text-dark);
        font-weight: 700;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .form-control, .form-select {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 0.7rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .form-control:disabled {
        background-color: var(--bg-light);
        color: var(--text-light);
    }

    .alert {
        border-radius: 8px;
        border: none;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background-color: rgba(16, 185, 129, 0.1);
        color: #065f46;
        border-left: 4px solid var(--primary-color);
    }

    .danger-zone {
        background-color: rgba(239, 68, 68, 0.05);
        border: 2px solid rgba(239, 68, 68, 0.2);
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 2rem;
    }

    .danger-zone-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        color: var(--danger);
        font-weight: 700;
    }

    .danger-zone-header i {
        font-size: 1.3rem;
    }

    .button-group {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border-color);
    }

    .button-group .btn {
        min-width: 120px;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="profile-header">
                    <h4>
                        <i class="bi bi-person-circle me-2"></i>
                        My Profile
                    </h4>
                </div>

                <div class="card-body p-4">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>Success!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Personal Information Section -->
                        <div class="form-section">
                            <div class="d-flex align-items-center mb-4">
                                <div class="me-4 position-relative">
                                    @if($user->avatar)
                                        <img id="avatar-preview" src="{{ $user->getAvatarUrl() }}" alt="Avatar" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                                    @else
                                        <div id="avatar-placeholder" class="rounded-circle bg-light d-flex align-items-center justify-content-center shadow-sm" style="width: 100px; height: 100px;">
                                            <i class="bi bi-person text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                        <img id="avatar-preview" src="" alt="Avatar" class="rounded-circle shadow-sm d-none" style="width: 100px; height: 100px; object-fit: cover;">
                                    @endif
                                </div>
                                <div>
                                    <h5>
                                        <i class="bi bi-person me-2" style="color: var(--primary-color);"></i>
                                        Personal Information
                                    </h5>
                                    <div class="mb-3">
                                        <label for="avatar" class="form-label">Change Avatar</label>
                                        <input type="file" class="form-control form-control-sm @error('avatar') is-invalid @enderror" id="avatar" name="avatar" accept="image/*" onchange="previewAvatar(this)">
                                        @error('avatar')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input id="name" 
                                           type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           name="name" 
                                           value="{{ old('name', $user->name) }}" 
                                           required>
                                    @error('name')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input id="email" 
                                           type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" 
                                           value="{{ old('email', $user->email) }}" 
                                           required>
                                    @error('email')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input id="phone" 
                                           type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           name="phone" 
                                           value="{{ old('phone', $user->phone) }}" 
                                           placeholder="+62 812-345-6789">
                                    @error('phone')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="role" class="form-label">Account Type</label>
                                    <div class="input-group">
                                        <input type="text" 
                                               class="form-control" 
                                               value="{{ $user->role === 'stakeholder' ? 'Stakeholder' : 'Tourist' }}" 
                                               disabled>
                                        <span class="input-group-text" style="border-left: none;">
                                            <i class="bi bi-badge-check" style="color: var(--primary-color);"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label for="address" class="form-label">Address</label>
                                <input id="address" 
                                       type="text" 
                                       class="form-control @error('address') is-invalid @enderror" 
                                       name="address" 
                                       value="{{ old('address', $user->address) }}" 
                                       placeholder="Street address">
                                @error('address')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Change Password Section -->
                        <div class="form-section">
                            <h5>
                                <i class="bi bi-key me-2" style="color: var(--primary-color);"></i>
                                Change Password
                            </h5>

                            <div class="row mb-0">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">New Password</label>
                                    <input id="password" 
                                           type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           name="password" 
                                           placeholder="Leave blank to keep current">
                                    @error('password')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Minimum 8 characters. Leave blank to keep current password</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input id="password_confirmation" 
                                           type="password" 
                                           class="form-control" 
                                           name="password_confirmation"
                                           placeholder="Re-enter new password">
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="button-group">
                            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                Save Changes
                            </button>
                        </div>

                        <!-- Info -->
                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                <strong>Account created:</strong> {{ $user->created_at->format('F d, Y') }}
                            </small>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone Card -->
            <div class="danger-zone">
                <div class="danger-zone-header">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Danger Zone</span>
                </div>
                <p class="text-dark mb-3">
                    Deleting your account is permanent. All your data will be lost and cannot be recovered.
                </p>
                <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                    <i class="bi bi-trash me-1"></i>
                    Delete My Account
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Delete Account</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete your account? This action cannot be undone.</p>
                <p class="text-danger"><strong>All your data will be permanently deleted.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="#" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete Account</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatar-preview');
            const placeholder = document.getElementById('avatar-placeholder');
            
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (placeholder) {
                placeholder.classList.add('d-none');
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
