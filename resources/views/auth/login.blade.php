@extends('layouts.app')

@section('title', 'Login')

@section('content')
<style>
    /* body {
        background: linear-gradient(135deg, #6B73FF 0%, #000DFF 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    } */

    .login-card {
        background-color: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 420px;
        text-align: center;
        animation: fadeIn 1s ease-in-out;
        margin: 0px auto;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-card h3 {
        margin-bottom: 30px;
        font-weight: 600;
        color: #333;
    }

    .form-control {
        border-radius: 8px;
        padding: 12px;
    }

    .btn-login {
        border-radius: 8px;
        padding: 10px;
        font-weight: 500;
    }

    .text-muted {
        font-size: 0.9rem;
    }

    .login-footer {
        margin-top: 15px;
        font-size: 0.85rem;
        color: #888;
    }
</style>

<div class="login-card">
    <h3>Welcome Back!</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="mb-3 text-start">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email">
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 text-start">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password">
            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">Login</button>
    </form>

    <div class="login-footer mt-3">
        &copy; {{ date('Y') }} Your Company. All rights reserved.
    </div>
</div>
@endsection
