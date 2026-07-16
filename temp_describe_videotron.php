<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
Illuminate\Support\Facades\Facade::setFacadeApplication($app);
$tables = ['videotron_channels', 'videotron_videos', 'videotron_requests'];
foreach ($tables as $table) {
    echo "Table: $table\n";
    try {
        $cols = Illuminate\Support\Facades\DB::select("DESCRIBE $table");
        foreach ($cols as $col) {
            echo implode(' | ', (array) $col) . "\n";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}
