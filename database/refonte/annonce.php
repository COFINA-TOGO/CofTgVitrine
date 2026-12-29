<?php
// Ajoute le numéro du service client au « Flash info » des réclamations.
// Rejouable. Usage : php database/refonte/annonce.php
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$numero = '+228 92 68 60 60';
$annonces = App\Models\Announcement::where('content', 'like', '%réclamations%')->get();
foreach ($annonces as $a) {
    if (! str_contains($a->content, $numero)) {
        $a->content = rtrim($a->content, " .\n")." au $numero.";
        $a->save();
    }
    echo $a->content."\n";
}
