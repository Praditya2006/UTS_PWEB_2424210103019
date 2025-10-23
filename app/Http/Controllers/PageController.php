<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class PageController extends Controller
{
    public function login() {
        return view('login');
    }

    public function dashboard(Request $request) {
        $username = $request->session()->get('username', 'Tamu');
        $jadwal = $request->session()->get('activities', []);
        return view('dashboard', compact('username','jadwal'));
    }

    public function profile(Request $request) {
        $username = $request->session()->get('username', 'Tamu');
        return view('profile', compact('username'));
    }

    public function pengelolaan(Request $request) {
        $activities = $request->session()->get('activities', []);
        return view('pengelolaan', compact('activities'));
    }

    public function simpanAktivitas(Request $request) {
        $activities = $request->session()->get('activities', []);

        $hari = $request->input('hari');
        $nama = $request->input('nama');
        $durasi = $request->input('durasi');
        $kalori = $request->input('kalori');

        $activities[$hari][] = [
            'name' => $nama,
            'duration' => $durasi,
            'calories' => $kalori,
        ];

        $request->session()->put('activities', $activities);

        return redirect()->route('pengelolaan');
    }

    public function loginPost(Request $request)
     {
        $username = $request->input('username');
        $request->session()->put('username', $username);
        return redirect()->route('dashboard');
    }
}
