@extends('layouts.auth')

@section('content')
    <div class="auth-card">
        <div class="text-center">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Sleepy Panda" style="height:52px;width:auto;">
            <div class="auth-muted mt-2">Masukkan OTP dan password baru</div>
        </div>

        @if(session('success'))
            <div class="alert alert-success py-2 mt-3 mb-0">{{ session('success') }}</div>
        @endif

        <div class="mt-4" style="background:rgba(27,31,59,.35); border:1px solid rgba(255,255,255,.08); border-radius:12px; padding:14px;">
            @if($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('reset.submit') }}">
                @csrf

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text sp-addon"><i class="bi bi-envelope"></i></span>
                        <input type="text" class="form-control sp-input" name="email" placeholder="Email"
                               value="{{ old('email', $email ?? '') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text sp-addon"><i class="bi bi-shield-lock"></i></span>
                        <input type="text" class="form-control sp-input" name="otp" placeholder="OTP"
                               value="{{ old('otp') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text sp-addon"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control sp-input" name="new_password" placeholder="Password Baru">
                    </div>
                </div>

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text sp-addon"><i class="bi bi-key-fill"></i></span>
                        <input type="password" class="form-control sp-input" name="new_password_confirmation" placeholder="Konfirmasi Password Baru">
                    </div>
                </div>

                <button type="submit" class="btn btn-sp btn-sp-accent w-100">Simpan Password Baru</button>

                <div class="text-center mt-2">
                    <a href="{{ route('login') }}" class="small">Kembali ke Login</a>
                </div>
            </form>
        </div>
    </div>
@endsection
