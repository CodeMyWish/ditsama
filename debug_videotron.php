<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Videotron;
use App\Models\VideotronRequest;

$approved = VideotronRequest::where('status', 'approved')
    ->where('start_at', '<=', now())
    ->where('end_at', '>=', now())
    ->count();

$active = Videotron::where('is_active', true)
    ->where('status', 'online')
    ->where('start_at', '<=', now())
    ->where('end_at', '>=', now())
    ->get();

$rows = Videotron::all();

echo "APPROVED_COUNT=$approved\n";

echo "ACTIVE_COUNT=" . $active->count() . "\n";

echo "ROWS=\n";
foreach ($rows as $row) {
    echo json_encode([
        'id' => $row->id,
        'name' => $row->name,
        'status' => $row->status,
        'is_active' => $row->is_active,
        'start_at' => $row->start_at,
        'end_at' => $row->end_at,
    ], JSON_PRETTY_PRINT) . "\n";
}
