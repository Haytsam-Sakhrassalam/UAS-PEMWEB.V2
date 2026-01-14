@extends('layouts.auth')

@section('content')
    <div class="auth-card text-center">
        <div class="brand">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Sleepy Panda">
        </div>
        <h4 class="mt-3 mb-0 fw-bold">Sleepy Panda</h4>

        <p class="auth-muted mt-4 mb-4">
            Mulai dengan masuk atau mendaftar untuk melihat analisa tidur mu
        </p>

        <a href="{{ route('login') }}" class="btn btn-sp btn-sp-accent w-100 mb-3">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn-sp btn-sp-ghost w-100">Daftar</a>
    </div>
@endsection
