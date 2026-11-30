<?php

use App\Http\Controllers\CandidaturaController;
use App\Http\Controllers\LembreteController;
use Illuminate\Support\Facades\Route;

// UC02 — Acompanhar candidatura
Route::get('/', [CandidaturaController::class, 'index'])->name('candidaturas.index');
Route::get('/candidaturas/{candidatura}', [CandidaturaController::class, 'show'])->name('candidaturas.show');
Route::post('/candidaturas/{candidatura}/etapa', [CandidaturaController::class, 'atualizarEtapa'])->name('candidaturas.etapa');
Route::post('/candidaturas/{candidatura}/compromissos', [CandidaturaController::class, 'agendar'])->name('candidaturas.agendar');

// Lembretes (RF06)
Route::get('/lembretes/pendentes', [LembreteController::class, 'pendentes'])->name('lembretes.pendentes');
