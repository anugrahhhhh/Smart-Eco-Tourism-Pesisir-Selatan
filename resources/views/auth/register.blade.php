@extends('layouts.auth')

@section('title', 'Register')

@push('styles')
<style>
    .auth-page {
        background: linear-gradient(135deg, #064e3b 0%, #065f46 25%, #003d33 75%, #0d9488 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
        position: relative;
        overflow: hidden;
    }

    .auth-page::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    .auth-page::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(20, 184, 166, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite reverse;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(20px); }
    }

    .container-auth {
        position: relative;
        z-index: 1;
        max-width: 520px;
        width: 100%;
    }

    .auth-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3), 0 0 1px rgba(255, 255, 255, 0.1) inset;
        overflow: hidden;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .auth-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 3rem 2rem;
        text-align: center;
        position: relative;
    }

    .auth-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    }

    .auth-header-icon {
        font-size: 3.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.2);
        width: 90px;
        height: 90px;
        border-radius: 20px;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: slideDown 0.6s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .auth-header h2 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }

    .auth-header p {
        font-size: 1rem;
        opacity: 0.9;
        margin-bottom: 0;
        font-weight: 500;
    }

    .auth-body {
        padding: 3rem 2.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.8rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label i {
        color: #10b981;
        font-size: 1.1rem;
    }

    .required-mark {
        color: #ef4444;
        font-weight: 800;
    }

    .form-control, .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.95rem 1.2rem;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #f8fafc;
        font-weight: 500;
    }

    .form-control::placeholder {
        color: #cbd5e1;
        font-weight: 400;
    }

    .form-control:focus, .form-select:focus {
        border-color: #10b981;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        outline: none;
    }

    .form-control.is-invalid {
        border-color: #ef4444;
    }

    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }

    .form-check {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 1.75rem;
    }

    .form-check-input {
        border-radius: 6px;
        width: 20px;
        height: 20px;
        border: 2px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 0.3rem;
        flex-shrink: 0;
    }

    .form-check-input:hover {
        border-color: #10b981;
        background-color: rgba(16, 185, 129, 0.05);
    }

    .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .form-check-label {
        cursor: pointer;
        font-weight: 500;
        color: #475569;
        font-size: 0.9rem;
        margin: 0;
        user-select: none;
    }

    .form-text {
        font-size: 0.8rem;
        color: #64748b;
        display: block;
        margin-top: 0.5rem;
        font-weight: 400;
    }

    .btn-register {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 1.1rem 1.5rem;
        font-size: 1rem;
        font-weight: 700;
        border-radius: 12px;
        width: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        margin-bottom: 1.5rem;
    }

    .btn-register::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        transition: left 0.5s ease;
    }

    .btn-register:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(16, 185, 129, 0.4);
    }

    .btn-register:hover::before {
        left: 100%;
    }

    .btn-register:active {
        transform: translateY(-1px);
    }

    .divider {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin: 2rem 0;
    }

    .divider hr {
        flex: 1;
        border: none;
        border-top: 2px solid #e2e8f0;
    }

    .divider-text {
        color: #64748b;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-google {
        width: 100%;
        background-color: white;
        border: 2px solid #e2e8f0;
        color: #0f172a;
        padding: 0.95rem 1.5rem;
        font-size: 0.95rem;
        font-weight: 700;
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .btn-google:hover {
        border-color: #10b981;
        background-color: #f0f4f8;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.2);
    }

    .auth-footer {
        text-align: center;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
        font-size: 0.95rem;
    }

    .auth-footer a {
        color: #10b981;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .auth-footer a:hover {
        color: #059669;
    }

    .alert {
        border-radius: 12px;
        border: none;
        padding: 1.2rem 1.5rem;
        margin-bottom: 2rem;
        border-left: 4px solid;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-danger {
        background-color: rgba(239, 68, 68, 0.08);
        color: #7f1d1d;
        border-left-color: #ef4444;
    }

    .alert-danger i {
        color: #ef4444;
        font-size: 1.25rem;
        flex-shrink: 0;
        margin-top: 0.2rem;
    }

    .alert strong {
        font-weight: 700;
        display: block;
        margin-bottom: 0.25rem;
    }

    .form-input-wrapper {
        position: relative;
    }

    .form-input-wrapper i {
        position: absolute;
        right: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        color: #cbd5e1;
        pointer-events: none;
        font-size: 1.1rem;
    }

    @media (max-width: 576px) {
        .auth-page {
            padding: 1rem;
        }

        .auth-card {
            border-radius: 16px;
        }

        .auth-header {
            padding: 2.5rem 1.5rem;
        }

        .auth-header-icon {
            width: 75px;
            height: 75px;
            font-size: 2.5rem;
        }

        .auth-body {
            padding: 2rem 1.5rem;
        }

        .btn-register {
            padding: 1rem 1.25rem;
        }
    }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="container-auth">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-header-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h2>Create Account</h2>
                <p>Join Smart Eco-Tourism Community</p>
            </div>

            <div class="auth-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <div>
                            <strong>Please fix the errors below:</strong>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="bi bi-person"></i>
                            Full Name <span class="required-mark">*</span>
                        </label>
                        <input id="name" 
                               type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               name="name" 
                               value="{{ old('name') }}" 
                               required 
                               autocomplete="name" 
                               autofocus
                               placeholder="John Doe">
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i>
                            Email Address <span class="required-mark">*</span>
                        </label>
                        <input id="email" 
                               type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autocomplete="email"
                               placeholder="your@email.com">
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i>
                            Password <span class="required-mark">*</span>
                        </label>
                        <input id="password" 
                               type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               name="password" 
                               required 
                               autocomplete="new-password"
                               placeholder="••••••••">
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Minimum 8 characters required
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="password-confirm" class="form-label">
                            <i class="bi bi-lock-check"></i>
                            Confirm Password <span class="required-mark">*</span>
                        </label>
                        <input id="password-confirm" 
                               type="password" 
                               class="form-control" 
                               name="password_confirmation" 
                               required 
                               autocomplete="new-password"
                               placeholder="••••••••">
                    </div>

                    <input type="hidden" name="role" value="tourist">

                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               id="terms" 
                               required>
                        <label class="form-check-label" for="terms">
                            I agree to the <strong>Terms and Conditions</strong>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-register">
                        <i class="bi bi-person-check"></i>
                        Create Account
                    </button>
                </form>

                <div class="divider">
                    <hr>
                    <span class="divider-text">OR</span>
                    <hr>
                </div>

                <a href="{{ route('auth.google') }}" class="btn btn-google">
                    <i class="bi bi-google"></i>
                    Sign up with Google
                </a>

                <div class="auth-footer">
                    Already have an account? 
                    <a href="{{ route('login') }}">Sign in here</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection