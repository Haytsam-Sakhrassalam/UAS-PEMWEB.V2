@extends('layouts.auth')

@section('content')
    <div class="auth-card">
        <div class="text-center">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Sleepy Panda" style="height:52px;width:auto;">
            <div class="auth-muted mt-2">Masuk menggunakan akun yang<br> sudah kamu daftarkan</div>
        </div>

        @if(session('success'))
            <div class="alert alert-success py-2 mt-3 mb-0">{{ session('success') }}</div>
        @endif

        @if($errors->has('auth'))
            <div class="alert alert-danger py-2 mt-3 mb-0">{{ $errors->first('auth') }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="mt-4">
            @csrf

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text sp-addon"><i class="bi bi-envelope"></i></span>
                    <input type="text" class="form-control sp-input" name="username" placeholder="username@gmail.com" value="{{ old('username') }}">
                </div>
            </div>

            <div class="mb-2">
                <div class="input-group">
                    <span class="input-group-text sp-addon"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control sp-input" name="password" placeholder="password">
                </div>
            </div>

            <div class="d-flex justify-content-end mb-4">
                <a href="{{ route('forgot') }}" class="small" style="color: var(--sp-accent);">lupa password?</a>
            </div>

            <button type="submit" class="btn btn-sp btn-sp-accent w-100">Masuk</button>

            <div class="text-center mt-2">
                <span class="auth-muted small">Belum memiliki akun? </span>
                <a href="{{ route('register') }}" class="small">daftar sekarang</a>
            </div>
        </form>
    </div>
@endsection
