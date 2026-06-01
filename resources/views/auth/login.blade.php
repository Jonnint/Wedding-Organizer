@extends('layouts.app')

@section('title', 'Login - AURALITE')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/form.css') }}">
@endpush

@section('content')
<div class="form-container">
    <div class="form-card">
        <h2>Login</h2>
        <p class="subtitle">Selamat datang kembali!</p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p style="margin: 5px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <div class="form-footer">
            <p>Belum punya akun? 
                <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
