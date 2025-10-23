@extends('layouts.app')

@section('title','Pengelolaan')

@section('content')
<h2>Tambah Aktivitas Latihan</h2>

<form action="{{ route('simpanAktivitas') }}" method="POST" class="mb-4">
    @csrf
    <div class="row g-2">
        <div class="col-md-2">
            <select name="hari" class="form-control" required>
                <option value="">Pilih Hari</option>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
                <option value="Minggu">Minggu</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama Olahraga" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="durasi" class="form-control" placeholder="Durasi" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="kalori" class="form-control" placeholder="Kalori" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Tambah</button>
        </div>
    </div>
</form>

<h4>Daftar Aktivitas:</h4>
@if(count($activities) > 0)
    @foreach($activities as $day => $dayActivities)
        <h5 class="mt-3">{{ $day }}</h5>
        <div class="row">
            @foreach($dayActivities as $activity)
                <div class="col-md-4 mb-3">
                    <div class="card p-2">
                        <h6>{{ $activity['name'] }}</h6>
                        <p>Durasi: {{ $activity['duration'] }}</p>
                        <p>Kalori: {{ $activity['calories'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
@else
    <p>Belum ada aktivitas.</p>
@endif
@endsection
