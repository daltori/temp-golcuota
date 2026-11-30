<?php

use Illuminate\Support\Facades\Route;

// Cada página: URL limpia, vista y datos que usa el layout.
// $title -> <title>, $active -> opción resaltada en el menú, $tab -> pestaña resaltada abajo (móvil).

Route::view('/', 'pages.index', ['title' => 'Inicio', 'active' => 'index', 'tab' => ''])->name('index');
Route::view('/proximos', 'pages.proximos', ['title' => 'Próximos partidos', 'active' => 'proximos', 'tab' => ''])->name('proximos');
Route::view('/apuesta', 'pages.apuesta', ['title' => 'Apuesta', 'active' => 'apuesta', 'tab' => ''])->name('apuesta');
Route::view('/journal', 'pages.journal', ['title' => 'Journal', 'active' => 'journal', 'tab' => 'journal'])->name('journal');
Route::view('/resultados', 'pages.resultados', ['title' => 'Resultados', 'active' => 'resultados', 'tab' => ''])->name('resultados');
Route::view('/equipo', 'pages.equipo', ['title' => 'Atlético Nacional', 'active' => 'equipo', 'tab' => 'proximos'])->name('equipo');
Route::view('/metodologia', 'pages.metodologia', ['title' => 'Metodología', 'active' => 'metodologia', 'tab' => ''])->name('metodologia');
Route::view('/autores', 'pages.autores', ['title' => 'Autores', 'active' => 'autores', 'tab' => ''])->name('autores');
Route::view('/juego-responsable', 'pages.juego-responsable', ['title' => 'Juego responsable', 'active' => 'juego-responsable', 'tab' => ''])->name('juego-responsable');
Route::view('/estados', 'pages.estados', ['title' => 'Estados', 'active' => 'estados', 'tab' => 'journal'])->name('estados');
Route::view('/inicio-lanzamiento', 'pages.inicio-lanzamiento', ['title' => 'Inicio en el lanzamiento', 'active' => 'index', 'tab' => 'index'])->name('inicio-lanzamiento');

// Compatibilidad con las URLs antiguas (.html) para no perder enlaces ni SEO.
foreach (['index', 'proximos', 'apuesta', 'journal', 'resultados', 'equipo', 'metodologia',
          'autores', 'juego-responsable', 'estados', 'inicio-lanzamiento'] as $p) {
    Route::permanentRedirect('/' . $p . '.html', $p === 'index' ? '/' : '/' . $p);
}
