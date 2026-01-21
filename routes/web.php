<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('homepage');

Route::get('/Chi-siamo', function () {
    return view('about-us');
})->name('about-us');

Route::get('/Servizi', function () {
    // Array associativo
    $services = [
        ['name' => 'Web design', 'icon' => 'bi-palette', 'color' => 'text-primary', 'desc' => 'Creiamo interfacce grafiche mozzafiato.'],
        ['name' => 'Web development', 'icon' => 'bi-code-slash', 'color' => 'text-success', 'desc' => 'Sviluppiamo applicazioni web robuste.'],
        ['name' => 'App development', 'icon' => 'bi-phone', 'color' => 'text-danger', 'desc' => 'App native per iOS e Android.'],
        ['name' => 'SEO', 'icon' => 'bi-search', 'color' => 'text-warning', 'desc' => 'Scaliamo le vette dei motori di ricerca.'],
        ['name' => 'Content Marketing', 'icon' => 'bi-megaphone', 'color' => 'text-info', 'desc' => 'Contenuti che catturano l\'attenzione.'],
    ];
    return view('services', ['services' => $services]);
})->name('services');

Route::get('/servizio/{name}', function ($name) {
    $services = [
        ['name' => 'Web design', 'icon' => 'bi-palette', 'color' => 'text-primary', 'desc' => 'Creiamo interfacce grafiche mozzafiato.'],
        ['name' => 'Web development', 'icon' => 'bi-code-slash', 'color' => 'text-success', 'desc' => 'Sviluppiamo applicazioni web robuste.'],
        ['name' => 'App development', 'icon' => 'bi-phone', 'color' => 'text-danger', 'desc' => 'App native per iOS e Android.'],
        ['name' => 'SEO', 'icon' => 'bi-search', 'color' => 'text-warning', 'desc' => 'Scaliamo le vette dei motori di ricerca.'],
        ['name' => 'Content Marketing', 'icon' => 'bi-megaphone', 'color' => 'text-info', 'desc' => 'Contenuti che catturano l\'attenzione.'],
    ];

    // Cerco l'array specifico che ha quel nome
    foreach ($services as $item) {
        if ($item['name'] == $name) {
            return view('service', ['service' => $item]);
        }
    }

    abort(404);
});
