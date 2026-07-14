@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
    <div class="card" style="max-width:480px;">
        <div class="card-title">Ganti Password</div>
        <form method="POST" action="{{ route('akun.update') }}">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label>Password Lama</label>
                <input type="password" class="form-control" name="current_password" required>
            </div>
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" class="form-control" name="password" required minlength="8">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" class="form-control" name="password_confirmation" required minlength="8">
            </div>

            <button type="submit" class="btn">Simpan Password</button>
        </form>
    </div>
@endsection
