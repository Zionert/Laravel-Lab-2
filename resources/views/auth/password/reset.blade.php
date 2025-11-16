@extends('layouts.app')

@section('title','Reset hasła')

@push('styles')
<style>
    .auth-container {
        max-width: 500px;
        margin: 0 auto;
    }
    .auth-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    .auth-header h1 {
        margin: 0 0 10px 0;
        color: #2d3748;
        font-size: 2rem;
    }
    .auth-header p {
        margin: 0;
        color: #718096;
    }
    .auth-form {
        background: white;
        padding: 30px;
        border: 1px solid #e2e8f0;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }
    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e0;
        border-radius: 0;
        font-size: 14px;
        font-family: inherit;
        box-sizing: border-box;
    }
    .form-group input:focus {
        outline: none;
        border-color: #2d3748;
        box-shadow: 0 0 0 3px rgba(45, 55, 72, 0.1);
    }
    .form-group input:disabled {
        background: #f7fafc;
        color: #718096;
        cursor: not-allowed;
    }
    .form-group small {
        color: #718096;
        font-size: 0.85rem;
        display: block;
        margin-top: 5px;
    }
    .btn-submit {
        background: #2d3748;
        color: #e2e8f0;
        padding: 12px 30px;
        border: 1px solid #4a5568;
        border-radius: 0;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        transition: all 0.2s;
        width: 100%;
    }
    .btn-submit:hover {
        background: #1a202c;
        color: #ffffff;
    }
    .auth-links {
        margin-top: 20px;
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    .auth-links a {
        color: #4F46E5;
        text-decoration: none;
        font-weight: 500;
    }
    .auth-links a:hover {
        text-decoration: underline;
    }
    .error-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .error-list li {
        padding: 5px 0;
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-header">
        <h1>Resetuj hasło</h1>
        <p>Wprowadź nowe hasło dla swojego konta</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="auth-form">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" value="{{ $email }}" disabled>
            </div>

            <div class="form-group">
                <label for="password">Nowe hasło:</label>
                <input type="password" id="password" name="password" required autofocus>
                <small>Minimum 8 znaków</small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Potwierdź nowe hasło:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-submit">Zresetuj hasło</button>
        </form>

        <div class="auth-links">
            <a href="{{ route('login') }}">Powrót do logowania</a>
        </div>
    </div>
</div>
@endsection

