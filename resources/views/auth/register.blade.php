@extends('layouts.auth')

@section('content')
    <div class="auth-card">
        <div class="text-center">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Sleepy Panda" style="height:52px;width:auto;">
            <div class="auth-muted mt-2">Daftar menggunakan email yang valid</div>
        </div>

        @if($errors->has('auth'))
            <div class="alert alert-danger py-2 mt-3 mb-0" id="serverError">{{ $errors->first('auth') }}</div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}" class="mt-4" id="regForm">
            @csrf

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text sp-addon"><i class="bi bi-envelope"></i></span>
                    <input type="text" class="form-control sp-input" name="username" id="username" placeholder="username@gmail.com" value="{{ old('username') }}">
                </div>
            </div>

            <div class="mb-2">
                <div class="input-group">
                    <span class="input-group-text sp-addon"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control sp-input" name="password" id="password" placeholder="password">
                </div>
            </div>

            <div class="d-flex justify-content-end mb-2">
                <small class="text-danger" id="clientError" style="display:none;">username/password incorrect</small>
            </div>

            <button type="submit" class="btn btn-sp btn-sp-accent w-100" id="btnRegister">Daftar</button>

            <div class="text-center mt-2">
                <span class="auth-muted small">Sudah memiliki akun? </span>
                <a href="{{ route('login') }}" class="small">masuk sekarang</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function(){
    const btn = document.getElementById('btnRegister');
    const u = document.getElementById('username');
    const p = document.getElementById('password');
    const err = document.getElementById('clientError');

    function validEmail(email){
        // basic email regex + domain check
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!re.test(email)) return false;
        const domain = (email.split('@')[1] || '').toLowerCase();
        if(domain === 'ganteng.com') return false;
        return true;
    }

    function check(){
        const emailOk = validEmail((u.value || '').trim());
        const passOk = (p.value || '').length > 8;

        if(emailOk && passOk){
            btn.disabled = false;
            err.style.display = 'none';
        }else{
            btn.disabled = true;
            err.style.display = 'inline';
        }
    }

    u.addEventListener('input', check);
    p.addEventListener('input', check);
    check();
})();
</script>
@endpush
