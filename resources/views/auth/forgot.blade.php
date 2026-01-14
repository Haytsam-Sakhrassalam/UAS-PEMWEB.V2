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

        <div class="mt-4" style="background:rgba(27,31,59,.35); border:1px solid rgba(255,255,255,.08); border-radius:12px; padding:14px;">
            <div class="text-center fw-bold mb-2">Lupa password?</div>
            <div class="auth-muted text-center small mb-3">
                Masukan email yang kamu gunakan untuk mendaftar, nanti password dan OTP dikirim ke email.
            </div>

            @if($errors->has('email'))
                <div class="alert alert-danger py-2">{{ $errors->first('email') }}</div>
            @endif

            <form method="POST" action="{{ route('forgot.submit') }}">
                @csrf
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text sp-addon"><i class="bi bi-envelope"></i></span>
                        <input type="text" class="form-control sp-input" name="email" placeholder="Email" value="{{ old('email') }}">
                    </div>
                </div>

                <button type="submit" class="btn btn-sp btn-sp-accent w-100">Reset Password</button>
                <div class="text-center mt-2">
                    <a href="{{ route('login') }}" class="small">Kembali ke Login</a>
                </div>
            </form>
        </div>
    </div>
@endsection
