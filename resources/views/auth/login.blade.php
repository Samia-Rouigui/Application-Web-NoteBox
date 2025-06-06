@extends('layouts.app')

@section('title', 'NoteBox - Connexion')

@section('styles')
<style>
    :root {
        --primary-purple: #6a4d2c;
        --secondary-purple: #846245;
        --light-purple: #e9d5ff;
        --dark-purple: #8f643c;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
    }
    
    .navbar {
        background-color: transparent;
        padding: 1rem 2rem;
        position: relative;
        z-index: 10;
    }
    
    .navbar-brand {
        color: white;
        font-weight: 600;
        font-size: 1.5rem;
    }
    
    .nav-link {
        color: white !important;
        margin-left: 1rem;
        font-size: 0.9rem;
    }
    
    .nav-link.active {
        font-weight: 600;
    }
    
    .purple-bg {
        position: relative;
        overflow: hidden;
    }
    
    .background-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
    }
    
    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.3);
        z-index: 2;
    }
    
    .login-container {
        padding: 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 80vh;
    }
    
    .login-box {
        max-width: 400px;
        margin: 0 auto;
    }
    
    .login-title {
        color: var(--dark-purple);
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 2rem;
    }
    
    .form-control {
        border-radius: 50px;
        padding: 0.75rem 1.5rem;
        border: 1px solid #e9ecef;
        margin-bottom: 1rem;
    }
    
    .btn-primary {
        background-color: var(--primary-purple);
        border-color: var(--primary-purple);
        border-radius: 50px;
        padding: 0.75rem;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        background-color: var(--dark-purple);
        border-color: var(--dark-purple);
    }
    
    .separator {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 1.5rem 0;
    }
    
    .separator::before,
    .separator::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e9ecef;
    }
    
    .separator span {
        padding: 0 1rem;
        color: #adb5bd;
    }
    
    .remember-me {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .form-check-label {
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    .forgot-password {
        color: #6c757d;
        font-size: 0.9rem;
        text-decoration: none;
    }
    
    .forgot-password:hover {
        color: var(--dark-purple);
    }
    
    .form-check-input:checked {
        background-color: var(--primary-purple);
        border-color: var(--primary-purple);
    }
    
    .password-toggle {
        position: absolute;
        top: 50%;
        right: 1rem;
        transform: translateY(-50%);
        color: #adb5bd;
        cursor: pointer;
        background: none;
        border: none;
    }
    
    .navbar-brand img {
        height: 90px;
        width: auto;
    }
    
    .btn-primary:focus,
    .btn-primary:active,
    .btn-primary:focus:active {
        background-color: var(--dark-purple) !important;
        box-shadow: none !important;
        outline: none !important;
    }

    /* Styles pour les messages d'alerte */
    .alert {
        margin-bottom: 1.5rem;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid transparent;
    }

    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }

    @media (max-width: 768px) {
        .purple-bg {
            min-height: 30vh;
        }
        
        .login-container {
            padding: 1.5rem;
            min-height: auto;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Left side with image background -->
        <div class="col-md-6 purple-bg vh-100">
            <img src="{{ asset('images/login.jpg') }}" alt="Background Image" class="background-image" />
            <div class="image-overlay"></div>
            
            <!-- Navigation -->
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo">
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}">HOME</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('login') }}">LOGIN</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('signup') }}">SIGN UP</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
        
        <!-- Right side with login form -->
        <div class="col-md-6">
            <div class="login-container">
                <div class="login-box">
                    <h2 class="login-title">Log in</h2>
                    
                    <!-- Messages de succès ou d'erreur -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                {{ $error }}
                            @endforeach
                        </div>
                    @endif
                    
                    <!-- Login Form -->
                    <form id="loginForm" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#adb5bd" class="bi bi-person" viewBox="0 0 16 16">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664z"/>
                                    </svg>
                                </span>
                                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" placeholder="Email" value="{{ old('username') }}" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#adb5bd" class="bi bi-lock" viewBox="0 0 16 16">
                                        <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2M5 8h6a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1"/>
                                    </svg>
                                </span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password" required>
                                <button type="button" class="password-toggle" id="togglePassword">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                        <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                                        <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <div class="remember-me">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMe" name="rememberMe">
                                <label class="form-check-label" for="rememberMe">
                                    Remember Me
                                </label>
                            </div>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>
                        
                        <button type="submit" class="btn btn-primary mb-3">Log in</button>
                        
                        <div class="separator">
                            <span>OR</span>
                        </div>
                        <a href="{{ route('signup') }}">    
                            <button type="button" class="btn btn-primary mb-3">Sign up</button>
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password toggle functionality
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        if (togglePassword && password) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                // Toggle eye icon
                if (type === 'text') {
                    togglePassword.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/><path d="M3.35 5.47q-.317.23-.636.483c-.264.203-.516.424-.757.66C1.012 7.629 0 9.125 0 9.125s.216.447.513.937c.93 1.53 2.628 3.677 5.092 5.293.222.147.452.287.689.42.1.046.202.09.305.133A7.5 7.5 0 0 0 8 16.5c1.22 0 2.347-.25 3.35-.71q.278-.149.53-.324c.166-.112.327-.23.48-.354.2-.16.393-.333.58-.517.76-.77 1.41-1.6 1.933-2.428.148-.236.285-.477.412-.722.058-.11.113-.22.165-.33.16-.346.3-.7.416-1.057C16.5 9.5 16.5 8.5 16 8c-.5-.5-1-1-2-1.5-1.08-.513-2.3-.85-3.56-1.014-.206-.028-.413-.05-.622-.068-.297-.025-.594-.035-.89-.036C8.9 5.38 8.44 5.4 8 5.5c-.34.07-.94.22-1.31.346a13 13 0 0 0-1.69.713l-.007.004a13 13 0 0 0-.644.387"/></svg>';
                } else {
                    togglePassword.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/></svg>';
                }
            });
        }
    });
</script>
@endsection
