<?php

namespace Database\Seeders;

use App\Models\Videotron;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class VideotronSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name'      => 'Videotron Alun-Alun',
                'location'  => 'Alun-Alun Sumedang',
                'status'    => 'online',
                'start_at'  => Carbon::today()->setTime(6, 0),
                'end_at'    => Carbon::today()->setTime(23, 0),
                'last_ping' => Carbon::now()->subMinutes(2),
            ],
            [
                'name'      => 'Videotron Simpang Lima',
                'location'  => 'Jl. Prabu Geusan Ulun',
                'status'    => 'online',
                'start_at'  => null,
                'end_at'    => null,
                'last_ping' => Carbon::now()->subMinutes(1),
            ],
            [
                'name'      => 'Videotron Terminal',
                'location'  => 'Terminal Bus Sumedang',
                'status'    => 'maintenance',
                'start_at'  => null,
                'end_at'    => null,
                'last_ping' => Carbon::now()->subHours(3),
            ],
            [
                'name'      => 'Videotron Pasar Baru',
                'location'  => 'Pasar Baru Sumedang',
                'status'    => 'offline',
                'start_at'  => null,
                'end_at'    => null,
                'last_ping' => null,
            ],
        ];

        foreach ($data as $row) {
            Videotron::create($row);
        }
    }
}
