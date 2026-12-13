<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// O dashboard agora passa pelo controller, que busca os vídeos do usuário logado.
Route::get('/dashboard', [VideoController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// O perfil fica só com 'auth' (padrão do Breeze): quem ainda não confirmou
// o e-mail precisa conseguir acessar a própria conta (ex.: para corrigir o e-mail).
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// As rotas de vídeo seguem a mesma regra do dashboard: 'auth' + 'verified'.
// Hoje o 'verified' não barra ninguém (o User não implementa MustVerifyEmail),
// mas, se a verificação de e-mail for ativada um dia, os vídeos já ficam protegidos.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/videos', [VideoController::class, 'store'])->name('videos.store');

    // Entrega o arquivo de vídeo. O controller confere se quem pede é o dono.
    Route::get('/videos/{video}', [VideoController::class, 'show'])->name('videos.show');
});

require __DIR__.'/auth.php';
