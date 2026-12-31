@extends('layout')
@section('title', 'Coba GarudaHub')
@section('content')
<section class="auth-form">
    <h1>Coba GarudaHub</h1>
    <p>Masuk sebagai klien untuk membuat proyek. Keluar lalu pilih developer untuk mengajukan penawaran. Kembali sebagai klien untuk memilih pemenang dan memberi rating.</p>
    @foreach(['klien','developer'] as $role)
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">
            <button class="btn" type="submit">Masuk sebagai {{ $role }}</button>
        </form>
    @endforeach
</section>
@endsection
