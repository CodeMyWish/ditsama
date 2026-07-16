<?php

namespace App\Filament\Resources\VideotronResource\Pages;

use App\Filament\Resources\VideotronResource;
use App\Models\Videotron;
use Filament\Resources\Pages\CreateRecord;

class CreateVideotron extends CreateRecord
{
    protected static string $resource = VideotronResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function handleRecordCreation(array $data): Videotron
    {
        // DEBUG MODE: uncomment baris bawah untuk lihat isi $data
         //dd($data);

        if (($data['mode'] ?? 'single') === 'playlist') {
            Videotron::where('is_active', true)->update(['is_active' => false]);
            Videotron::where('mode', 'playlist')->delete();

            $first = null;
            foreach ([1, 2, 3] as $i) {
                $record = Videotron::create([
                    'name' => $data["name_{$i}"] ?? '',
                    'video_url' => $this->resolveUpload($data["video_url_{$i}"] ?? null),
                    'running_text' => $data["running_text_{$i}"] ?? null,
                    'mode' => 'playlist',
                    'is_active' => true,
                    'status' => $data['status'] ?? 'online',
                    'start_at' => $data['start_at'],
                    'end_at' => $data['end_at'],
                    'last_ping' => $data['last_ping'] ?? now(),
                    'playlist_order' => $i,
                ]);

                if ($i === 1) {
                    $first = $record;
                }
            }

            return $first;
        }

        Videotron::where('mode', 'single')
            ->where('is_active', true)
            ->update(['is_active' => false]);

        return Videotron::create([
            'name' => $data['name'] ?? '',
            'video_url' => $this->resolveUpload($data['video_url'] ?? null),
            'running_text' => $data['running_text'] ?? null,
            'mode' => 'single',
            'is_active' => true,
            'status' => $data['status'] ?? 'online',
            'start_at' => $data['start_at'],
            'end_at' => $data['end_at'],
            'last_ping' => $data['last_ping'] ?? now(),
            'playlist_order' => null,
        ]);
    }

    private function resolveUpload(mixed $value): ?string
    {
        if (is_array($value)) {
            return array_values($value)[0] ?? null;
        }
        return $value ?: null;
    }
}
