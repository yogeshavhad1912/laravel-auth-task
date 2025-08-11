@extends('layouts.app')

@section('content')
<div class="body-gradient-purple">
    <div class="auth-card">
        <h3 class="text-center mb-4">Login</h3>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-floating mb-3">
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                <label for="email"><i class="fa fa-envelope me-2"></i>Email Address</label>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="current-password">
                <label for="password"><i class="fa fa-lock me-2"></i>Password</label>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">
                    Remember Me
                </label>
            </div>

            <button type="submit" class="btn btn-gradient w-100 py-2">
                Login
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('password.request') }}">Forgot Your Password?</a> <br>
                <a href="{{ route('register') }}">Don't have an account? Sign Up</a>
            </div>
        </form>
    </div>
</div>
@endsection
