@extends('layout')

@section('title', 'Login MPM - Politeknik Astra')

@section('content')
<div class="container" style="display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 200px); padding: 40px 0;">
    <div class="card" style="width: 100%; max-width: 450px; text-align: center;">
        <img src="{{ asset('img/logo_mpm.png') }}" alt="Logo MPM" style="height: 80px; width: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; display: inline-block;">
        <h2 style="font-weight: 800; font-size: 1.75rem; margin-bottom: 8px; color: var(--text-main);">Login Anggota MPM</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 28px;">
            Masukkan NIM dan password Anda untuk masuk ke sistem kelola aspirasi mahasiswa.
        </p>

        @if($errors->any())
            <div style="background-color: var(--danger-light); border: 1.5px solid rgba(239, 68, 68, 0.3); padding: 12px; border-radius: var(--radius-md); margin-bottom: 20px; text-align: left;">
                <ul style="padding-left: 20px; color: var(--danger); font-size: 0.88rem; font-weight: 600;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nim" class="form-label">NIM (Nomor Induk Mahasiswa)</label>
                <input type="text" name="nim" id="nim" class="form-control" value="{{ old('nim') }}" placeholder="Masukkan NIM Anda" required autofocus>
            </div>

            <div class="form-group" style="margin-bottom: 28px;">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan Password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Masuk Ke Dashboard
            </button>
        </form>

        <div style="margin-top: 24px; font-size: 0.8rem; color: var(--text-muted); border-top: 1.5px solid var(--border-color); padding-top: 16px;">
            Hanya anggota MPM Politeknik Astra terdaftar yang memiliki otorisasi untuk mengakses portal ini.
        </div>
    </div>
</div>
@endsection
