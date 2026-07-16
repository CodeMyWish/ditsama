<?php

namespace App\Filament\Resources\VideotronRequestsResource\Pages;

use App\Filament\Resources\VideotronRequestsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVideotronRequests extends EditRecord
{
    protected static string $resource = VideotronRequestsResource::class;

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
        // Data sudah ada di kolom name_2, name_3, video_url_2, video_url_3
        // Tidak perlu transform, langsung return
        return $data;
    }

    // Simpan perubahan
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (($data['mode'] ?? 'single') === 'playlist') {
            return [
                'mode'        => 'playlist',
                'name'        => $data['name'] ?? '',
                'video_url'   => $this->resolveUpload($data['video_url'] ?? null),
                'name_2'      => $data['name_2'] ?? '',
                'video_url_2' => $this->resolveUpload($data['video_url_2'] ?? null),
                'name_3'      => $data['name_3'] ?? '',
                'video_url_3' => $this->resolveUpload($data['video_url_3'] ?? null),
                'start_at'    => $data['start_at'],
                'end_at'      => $data['end_at'],
                'status'      => $data['status'] ?? 'pending',
            ];
        }

        return [
            'mode'      => 'single',
            'name'      => $data['name'] ?? '',
            'video_url' => $this->resolveUpload($data['video_url'] ?? null),
            'start_at'  => $data['start_at'],
            'end_at'    => $data['end_at'],
            'status'    => $data['status'] ?? 'pending',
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
