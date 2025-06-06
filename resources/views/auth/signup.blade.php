@extends('layouts.app')

@section('title', 'NoteBox - Inscription')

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

   .navbar {
        background-color: transparent;
        padding: 1rem 2rem;
        position: relative;
        z-index: 10;
    }

    .form-container {
        max-width: 450px;
        width: 100%;
        padding: 2rem;
    }

    .form-title {
        color: var(--dark-purple);
        font-weight: bold;
        margin-bottom: 2rem;
    }

    .form-control {
        border-radius: 50px;
        padding-left: 1rem;
        padding-right: 3rem;
    }

    .password-field {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6c757d;
        font-size: 1.1rem;
    }

    .btn-primary {
        background-color: var(--primary-purple);
        border: none;
        border-radius: 50px;
        padding: 0.75rem;
        font-weight: bold;
    }
  
    .btn-primary:focus,
    .btn-primary:active,
    .btn-primary:focus:active {
        background-color: var(--dark-purple) !important;
        box-shadow: none !important;
        outline: none !important;
    }

    .btn-primary:hover {
        background-color: var(--dark-purple);
    }

    .divider-text {
        color: #adb5bd;
    }

    .navbar-brand img {
        height: 90px;
        width: auto;
    }
    

    /* Styles pour les messages d'alerte */
    .alert {
        margin-bottom: 1.5rem;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid transparent;
    }

    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }

    @media (max-width: 768px) {
        .background-image {
            object-fit: cover;
        }
    }
    
</style>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Left side -->
        <div class="col-md-6 purple-bg vh-100">
            <img src="{{ asset('images/signup.jpg') }}" alt="Background" class="background-image">
            <div class="image-overlay"></div>
            <nav class="navbar navbar-expand-lg navbar-dark px-4">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo">
                </a>
                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">HOME</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">LOGIN</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('signup') }}">SIGN UP</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <!-- Right side -->
        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="form-container">
                <h2 class="form-title text-center">Sign Up</h2>
                
                <!-- Messages d'erreur -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form id="signupForm" method="POST" action="{{ route('signup') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control @error('fullName') is-invalid @enderror" id="fullName" name="fullName" placeholder="Daniel Gallego" value="{{ old('fullName') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="hello@example.com" value="{{ old('email') }}" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="password-field">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                <button class="password-toggle" type="button" onclick="togglePassword(event, 'password')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="password-field">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                <button class="password-toggle" type="button" onclick="togglePassword(event, 'password_confirmation')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary w-100">Create Account</button>
                    </div>
                    <div class="text-center my-2">
                        <span class="divider-text">Or</span>
                    </div>
                    <div class="mb-3">
                        <a href="{{ route('login') }}">
                            <button type="button" class="btn btn-primary w-100">Log In</button>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePassword(event, inputId) {
        const input = document.getElementById(inputId);
        const icon = event.currentTarget.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endsection
