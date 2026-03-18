@extends('layouts.auth')

@section('title', 'Admin Login')

@push('styles')
<style>
    .auth-page {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 25%, #003d33 75%, #10b981 100%);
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
        background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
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
        max-width: 480px;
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
        margin-bottom: 1.75rem;
    }

    .form-label {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.8rem;
        font-size: 0.95rem;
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

    .form-control {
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

    .form-control:focus {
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

    .invalid-feedback {
        color: #ef4444;
        font-size: 0.85rem;
        font-weight: 500;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 2rem;
    }

    .form-check-input {
        border-radius: 6px;
        width: 20px;
        height: 20px;
        border: 2px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.3s ease;
        margin: 0;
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
        margin: 0;
        user-select: none;
    }

    .forgot-password {
        margin: 0 0 2rem 0;
    }

    .forgot-password a {
        font-size: 0.85rem;
        text-decoration: none;
        color: #10b981;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .forgot-password a:hover {
        color: #059669;
        transform: translateX(2px);
    }

    .btn-signin {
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

    .btn-signin::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        transition: left 0.5s ease;
    }

    .btn-signin:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(16, 185, 129, 0.4);
    }

    .btn-signin:hover::before {
        left: 100%;
    }

    .btn-signin:active {
        transform: translateY(-1px);
    }

    .auth-footer {
        text-align: center;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
        font-size: 0.95rem;
    }

    .auth-footer p {
        margin: 0.75rem 0;
    }

    .auth-footer a {
        color: #10b981;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .auth-footer a:hover {
        color: #059669;
        transform: translateX(2px);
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

    .alert-success {
        background-color: rgba(34, 197, 94, 0.08);
        color: #15803d;
        border-left-color: #22c55e;
    }

    .alert-success i {
        color: #22c55e;
        font-size: 1.25rem;
        flex-shrink: 0;
        margin-top: 0.2rem;
    }

    .alert strong {
        font-weight: 700;
        display: block;
        margin-bottom: 0.25rem;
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

        .btn-signin {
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
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h2>Admin Portal</h2>
                <p>Administration Dashboard Access</p>
            </div>

            <div class="auth-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>
                            <strong>Success!</strong>
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i>
                            Email Address
                        </label>
                        <input id="email" 
                               type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autocomplete="email" 
                               autofocus
                               placeholder="admin@email.com">
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i>
                            Password
                        </label>
                        <input id="password" 
                               type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               name="password" 
                               required 
                               autocomplete="current-password"
                               placeholder="••••••••">
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="forgot-password">
                        <a href="{{ route('password.request') }}">
                            <i class="bi bi-question-circle"></i>
                            Forgot your password?
                        </a>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="remember" 
                               id="remember" 
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Keep me signed in for 7 days
                        </label>
                    </div>

                    <button type="submit" class="btn btn-signin">
                        <i class="bi bi-arrow-right-circle"></i>
                        Admin Sign In
                    </button>
                </form>

                <div class="auth-footer">
                    <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 1rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        Other portals:
                    </p>
                    <a href="{{ route('login') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                        <i class="bi bi-person"></i>
                        Tourist Portal
                    </a>
                    <br>
                    <a href="{{ route('stakeholder.login') }}" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="bi bi-buildings"></i>
                        Stakeholder Portal
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
