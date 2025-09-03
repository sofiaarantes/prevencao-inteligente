<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConteudoController;
use App\Http\Controllers\QuizController;

Route::get('/', function () {
    return view('index');
})->name("index");

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('dashboard', [ConteudoController::class, 'index'])->name('dashboard');
});

Route::get('/metodos-barreira', function () {
    return view('metodos/barreira');
})->name("barreira");

Route::get('/metodos-hormonais', function () {
    return view('metodos/hormonais');
})->name("hormonais");

Route::get('/metodos-intrauterinos', function () {
    return view('metodos/intrauterino');
})->name("intrauterino");

Route::get('/metodos-definitivos', function () {
    return view('metodos/definitivos');
})->name("definitivos");

Route::get('/quiz', [QuizController::class, 'showQuestion1'])->name('quiz');
Route::post('/quiz/p1', [QuizController::class, 'submitQuestion1'])->name('quiz.p1.submit');
Route::get('/quiz/p2', [QuizController::class, 'showQuestion2'])->name('pergunta2');
Route::post('/quiz/p2', [QuizController::class, 'submitQuestion2'])->name('quiz.p2.submit');
Route::get('/quiz/p3', [QuizController::class, 'showQuestion3'])->name('pergunta3');
Route::post('/quiz/p3', [QuizController::class, 'submitQuestion3'])->name('quiz.p3.submit');
Route::get('/quiz/p4', [QuizController::class, 'showQuestion4'])->name('pergunta4');
Route::post('/quiz/p4', [QuizController::class, 'submitQuestion4'])->name('quiz.p4.submit');
Route::get('/quiz/p5', [QuizController::class, 'showQuestion5'])->name('pergunta5');
Route::post('/quiz/p5', [QuizController::class, 'submitQuestion5'])->name('quiz.p5.submit');
Route::get('/quiz/result', [QuizController::class, 'showResult'])->name('quiz.result');

Route::get('/conteudos/{id}/edit', [ConteudoController::class, 'edit'])->name('conteudos.edit');

Route::get('/conteudos/create', )->name('conteudos.create');

Route::get('/conteudosControle', [ConteudoController::class, 'index'])->name("conteudosControle");

Route::resource('conteudos', ConteudoController::class);

Route::get('/conteudo/{id}', [ConteudoController::class, 'show'])->name('conteudo.show');

Route::get('/doencas', [ConteudoController::class, 'doencas'])->name('doencas');
Route::get('/metodos', [ConteudoController::class, 'metodos'])->name('metodos');
Route::get('/corpodaMulher', [ConteudoController::class, 'corpodaMulher'])->name('corpodaMulher');
Route::get('/gravidez', [ConteudoController::class, 'gravidez'])->name('gravidez');



