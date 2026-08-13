<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Mapel;

$mapels = Mapel::all();
foreach ($mapels as $mapel) {
    echo "ID: {$mapel->id} | Name: {$mapel->nama_mapel} | Kelompok: {$mapel->kelompok} | Paket ID: {$mapel->paket_id}\n";
}
