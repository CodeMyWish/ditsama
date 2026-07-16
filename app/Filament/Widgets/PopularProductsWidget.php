<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\Widget;

class PopularProductsWidget extends Widget
{
    protected static string $view = 'filament.widgets.popular-products-widget';
    protected static ?int $sort = 3;

    protected function getViewData(): array
    {
        return [
            'products' => Product::with('category')->take(5)->get()//
        ];
    }
}
