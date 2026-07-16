<?php

use App\Filament\Resources\VideotronResource\Pages\ListVideotrons;

it('shows request video action on the videotron list page', function () {
    $page = new ListVideotrons();

    $method = new ReflectionMethod($page, 'getHeaderActions');
    $method->setAccessible(true);

    $actions = $method->invoke($page);

    expect($actions)
        ->toBeArray()
        ->toHaveCount(2);

    $labels = collect($actions)
        ->map(fn($action) => method_exists($action, 'getLabel') ? $action->getLabel() : null)
        ->filter()
        ->values();

    expect($labels->first())->toBe('Request');
    expect($labels)->toContain('Request');
});
