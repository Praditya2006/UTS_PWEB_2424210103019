@extends('layouts.app')

@section('title','Profile')

@section('content')
<h2>Profil Pengguna</h2>
<div class="card p-3">
    <h4>Selamat datang, {{ $username }}!</h4>
    <p>Ini halaman profile sederhana.</p>
</div>
@endsection