<?php

namespace App\Filament\Resources\VideotronResource\Pages;

use App\Filament\Resources\VideotronResource;
use App\Models\Videotron;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVideotron extends EditRecord
{
    protected static string $resource = VideotronResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    // Load data playlist ke form saat edit
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (($data['mode'] ?? 'single') === 'playlist') {
            // Ambil semua video playlist berdasarkan playlist_order
            $playlist = Videotron::where('mode', 'playlist')
                ->where('is_active', true)
                ->orderBy('playlist_order')
                ->get();

            $data['name_1']      = $playlist->firstWhere('playlist_order', 1)?->name ?? '';
            $data['video_url_1'] = $playlist->firstWhere('playlist_order', 1)?->video_url ?? null;
            $data['name_2']      = $playlist->firstWhere('playlist_order', 2)?->name ?? '';
            $data['video_url_2'] = $playlist->firstWhere('playlist_order', 2)?->video_url ?? null;
            $data['name_3']      = $playlist->firstWhere('playlist_order', 3)?->name ?? '';
            $data['video_url_3'] = $playlist->firstWhere('playlist_order', 3)?->video_url ?? null;
        }

        return $data;
    }

    // Simpan perubahan playlist
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (($data['mode'] ?? 'single') === 'playlist') {
            // Hapus semua playlist lama
            Videotron::where('mode', 'playlist')->delete();

            // Buat ulang 3 video dengan urutan baru
            foreach ([1, 2, 3] as $i) {
                Videotron::create([
                    'name'           => $data["name_{$i}"] ?? '',
                    'video_url'      => $this->resolveUpload($data["video_url_{$i}"] ?? null),
                    'mode'           => 'playlist',
                    'is_active'      => true,
                    'status'         => $data['status'] ?? 'online',
                    'start_at'       => $data['start_at'],
                    'end_at'         => $data['end_at'],
                    'last_ping'      => now(),
                    'playlist_order' => $i,
                ]);
            }

            // Return data untuk record saat ini (video pertama)
            return [
                'name'           => $data['name_1'] ?? '',
                'video_url'      => $this->resolveUpload($data['video_url_1'] ?? null),
                'mode'           => 'playlist',
                'is_active'      => true,
                'status'         => $data['status'] ?? 'online',
                'start_at'       => $data['start_at'],
                'end_at'         => $data['end_at'],
                'last_ping'      => now(),
                'playlist_order' => 1,
            ];
        }

        // Single
        return [
            'name'           => $data['name'] ?? '',
            'video_url'      => $this->resolveUpload($data['video_url'] ?? null),
            'mode'           => 'single',
            'is_active'      => true,
            'status'         => $data['status'] ?? 'online',
            'start_at'       => $data['start_at'],
            'end_at'         => $data['end_at'],
            'last_ping'      => now(),
            'playlist_order' => null,
        ];
    }

    private function resolveUpload(mixed $value): ?string
    {
        if (is_array($value)) {
            return array_values($value)[0] ?? null;
        }
        return $value ?: null;
    }
}
