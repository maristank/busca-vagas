<?php

use App\Http\Controllers\CandidaturaController;
use App\Http\Controllers\LembreteController;
use App\Http\Controllers\VagaController;
use Illuminate\Support\Facades\Route;

// UC01 — Registrar candidatura
Route::get('/vagas', [VagaController::class, 'index'])->name('vagas.index');
Route::get('/vagas/nova', [VagaController::class, 'create'])->name('vagas.create');
Route::post('/vagas', [VagaController::class, 'store'])->name('vagas.store');
Route::post('/vagas/{vaga}/candidatura', [VagaController::class, 'candidatar'])->name('vagas.candidatar');

// UC02 — Acompanhar candidatura
Route::get('/', [CandidaturaController::class, 'index'])->name('candidaturas.index');
Route::get('/candidaturas/{candidatura}', [CandidaturaController::class, 'show'])->name('candidaturas.show');
Route::post('/candidaturas/{candidatura}/etapa', [CandidaturaController::class, 'atualizarEtapa'])->name('candidaturas.etapa');
Route::post('/candidaturas/{candidatura}/compromissos', [CandidaturaController::class, 'agendar'])->name('candidaturas.agendar');

// Lembretes (RF06)
Route::get('/lembretes/pendentes', [LembreteController::class, 'pendentes'])->name('lembretes.pendentes');
