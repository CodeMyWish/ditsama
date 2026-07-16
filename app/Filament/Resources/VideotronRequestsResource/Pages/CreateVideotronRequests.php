<?php

namespace App\Filament\Resources\VideotronRequestsResource\Pages;

use App\Filament\Resources\VideotronRequestsResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVideotronRequests extends CreateRecord
{
    protected static string $resource = VideotronRequestsResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['mode'] ?? 'single') === 'playlist') {
            return [
                'mode'            => 'playlist',
                'status'          => 'pending',
                'name'            => $data['name'] ?? '',
                'video_url'       => $this->resolveUpload($data['video_url'] ?? null),
                'running_text'    => $data['running_text'] ?? null,
                'name_2'          => $data['name_2'] ?? '',
                'video_url_2'     => $this->resolveUpload($data['video_url_2'] ?? null),
                'running_text_2'  => $data['running_text_2'] ?? null,
                'name_3'          => $data['name_3'] ?? '',
                'video_url_3'     => $this->resolveUpload($data['video_url_3'] ?? null),
                'running_text_3'  => $data['running_text_3'] ?? null,
                'start_at'        => $data['start_at'],
                'end_at'          => $data['end_at'],
            ];
        }

        return [
            'mode'         => 'single',
            'status'       => 'pending',
            'name'         => $data['name'] ?? '',
            'video_url'    => $this->resolveUpload($data['video_url'] ?? null),
            'running_text' => $data['running_text'] ?? null,
            'start_at'     => $data['start_at'],
            'end_at'       => $data['end_at'],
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
