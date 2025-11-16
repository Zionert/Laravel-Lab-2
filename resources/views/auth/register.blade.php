@extends('layouts.app')

@section('title','Rejestracja')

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
        <h1>Rejestracja</h1>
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
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label for="name">Imię i nazwisko:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Hasło:</label>
                <input type="password" id="password" name="password" required>
                <small style="color: #718096; font-size: 0.85rem; display: block; margin-top: 5px;">
                    Minimum 8 znaków
                </small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Potwierdź hasło:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-submit">Zarejestruj się</button>
        </form>

        <div class="auth-links">
            <a href="{{ route('login') }}">Masz już konto? Zaloguj się</a>
        </div>
    </div>
</div>
@endsection

