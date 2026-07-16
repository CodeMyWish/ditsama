<?php

use App\Models\Videotron;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/videotron', function () {
    // Cek single aktif dulu
    $single = Videotron::where('mode', 'single')
        ->where('is_active', true)
        ->where('status', 'online')
        ->where('start_at', '<=', now())
        ->where('end_at', '>=', now())
        ->first();

    if ($single) {
        $videos = collect([$single]);
        return view('videotron', compact('videos'));
    }

    // Kalau tidak ada single aktif, ambil playlist
    $videos = Videotron::where('mode', 'playlist')
        ->where('is_active', true)
        ->where('status', 'online')
        ->where('start_at', '<=', now())
        ->where('end_at', '>=', now())
        ->orderBy('playlist_order')
        ->get();

    return view('videotron', compact('videos'));
})->name('videotron');

Route::get('/videotron/requests', function () {
    $requests = collect();
    try {
        $requests = DB::table('requests')->get();
    } catch (\Throwable) {
        $requests = collect();
    }
    return view('Requeslist', compact('requests'));
})->name('videotron.requests');
