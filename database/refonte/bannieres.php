<?php
// Refonte : dépublie les bannières actuelles (visuels IA) et publie des photos réelles.
// Rejouable. Usage : php database/refonte/bannieres.php
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Slider;
use Illuminate\Support\Facades\Storage;

// Affichées de la dernière à la première (le site inverse l'ordre de l'API, trié par id décroissant).
$slides = [
    'accueil-client' => "Institution d'épargne et de crédit pour les PME et les particuliers",
    'entrepreneur-telephone' => 'COFINA Togo, votre partenaire de croissance',
    'commercante' => 'Engagés pour le développement des entrepreneurs au Togo',
];
$paths = [];
foreach ($slides as $name => $text) {
    $file = "sliders/refonte-$name.jpg";
    Storage::disk('public')->put($file, file_get_contents(resource_path("js/assets/images/photos/$name.jpg")));
    $paths[$name] = "/storage/$file";
}
$user = Slider::query()->value('user_id');
Slider::whereNotIn('slide_path', $paths)->update(['is_published' => 0]);
foreach ($slides as $name => $text) {
    $slider = Slider::where('slide_path', $paths[$name])->first() ?? new Slider();
    $slider->forceFill(['slide_path' => $paths[$name], 'text' => $text, 'is_published' => 1, 'user_id' => $user])->save();
}
echo Slider::where('is_published', 1)->count()." bannières publiées\n";
