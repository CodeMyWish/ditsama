<?php

namespace App\Filament\Resources\RoleAksesResource\Pages;

use App\Filament\Resources\RoleAksesResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Grid;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;

class EditRoleAkses extends EditRecord
{
    protected static string $resource = RoleAksesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function getTitle(): string
    {
        $record = $this->getRecord();
        return "Kelola Menu untuk role: {$record->name}";
    }

    public function form(Form $form): Form
    {
        $role = $this->getRecord();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        // Get all permissions, group by resource name
        $allPermissions = Permission::all();
        $grouped = [];
        $excludedResourceParts = [
            'brand',
            'any_brand',
            'category',
            'any_category',
            'customer',
            'any_customer',
            'order',
            'any_order',
            'product',
            'any_product',
            'sub::category',
            'any_sub::category',
        ];

        foreach ($allPermissions as $permission) {
            // Permission names like: view_order, create_order, update_product, force_delete_customer, etc.
            $parts = explode('_', $permission->name, 2);
            if (count($parts) === 2) {
                $action = $parts[0]; // create, view, update, delete, force
                if ($action === 'force' || in_array($parts[1], $excludedResourceParts, true)) {
                    continue;
                }

                $resource = Str::title(str_replace('_', ' ', $parts[1])); // Order, Product
                $grouped[$resource][$permission->name] = $action;
            } else {
                $grouped['Other'][$permission->name] = $permission->name;
            }
        }

        $sections = [];

        foreach ($grouped as $resourceName => $permissions) {
            $toggles = [];
            foreach ($permissions as $permName => $action) {
                $toggles[] = Toggle::make("permissions.{$permName}")
                    ->label(Str::upper($action))
                    ->default(in_array($permName, $rolePermissions))
                    ->onColor('success')
                    ->offColor('gray')
                    ->inline(false);
            }

            $sections[] = Section::make($resourceName)
                ->schema([
                    Grid::make(4)->schema($toggles),
                ])
                ->compact()
                ->collapsible();
        }

        return $form->schema([
            Section::make('Konfigurasi Izin Akses Menu')
                ->description('Pilih izin yang akan diberikan untuk role ini pada setiap menu.')
                ->schema($sections),
        ]);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $role = $this->getRecord();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        $permissionsData = [];
        $allPermissions = Permission::all();

        foreach ($allPermissions as $permission) {
            $permissionsData[$permission->name] = in_array($permission->name, $rolePermissions);
        }

        $data['permissions'] = $permissionsData;
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // We handle permission sync manually in afterSave
        return $data;
    }

    protected function afterSave(): void
    {
        $role = $this->getRecord();
        $formData = $this->form->getState();
        $permissionsData = $formData['permissions'] ?? [];

        $toGive = collect($permissionsData)
            ->filter(fn($val) => $val === true)
            ->keys()
            ->toArray();

        $role->syncPermissions($toGive);
    }
}
