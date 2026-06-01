@extends('layouts.app')

@section('title', 'Register - AURALITE')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/form.css') }}">
@endpush

@section('content')
<div class="form-container">
    <div class="form-card">
        <h2>Register</h2>
        <p class="subtitle">Buat akun baru</p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p style="margin: 5px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="no_telp">No. Telepon</label>
                <input type="text" name="no_telp" id="no_telp" value="{{ old('no_telp') }}">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required>
            </div>

            <button type="submit" class="btn-submit">Register</button>
        </form>

        <div class="form-footer">
            <p>Sudah punya akun? 
                <a href="{{ route('login') }}">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
