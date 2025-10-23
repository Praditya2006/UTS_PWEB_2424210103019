@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<h2>Selamat datang, {{ $username }}!</h2>
<h4 class="mt-4">Jadwal Latihan:</h4>

@if(count($jadwal) > 0)
    @foreach($jadwal as $day => $dayActivities)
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
    <p>Belum ada jadwal latihan. Tambahkan di <a href="{{ route('pengelolaan') }}">Pengelolaan</a>.</p>
@endif
@endsection
