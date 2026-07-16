<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\Widget;

class CategoriesGridWidget extends Widget
{
    protected static string $view = 'filament.widgets.categories-grid-widget';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 2;

    protected function getViewData(): array
    {
        return [
            'categories' => Category::withCount('products')->take(6)->get(),
        ];
    }
}
