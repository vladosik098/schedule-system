<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WykladowcaController;
use App\Http\Controllers\KierunekController;
use App\Http\Controllers\GrupaController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\DostepnoscWykladowcyController;
use App\Http\Controllers\PrzedmiotController;
use App\Http\Controllers\SemestrController;
use App\Http\Controllers\KonfliktController;
use App\Http\Controllers\PublicPlanController;
use App\Http\Controllers\RaportController;

Route::resource('kierunki', KierunekController::class);
Route::resource('grupy', GrupaController::class);
Route::resource('wykladowcy', WykladowcaController::class);
Route::resource('sale', SalaController::class);
Route::post('/semestry/{id}/aktywuj', [SemestrController::class, 'ustawAktywny'])->name('semestry.aktywuj');
Route::post('/semestry/{id}/archiwizuj', [SemestrController::class, 'archiwizuj'])->name('semestry.archiwizuj');
Route::post('/semestry/{id}/przywroc', [SemestrController::class, 'przywroc'])->name('semestry.przywroc');
Route::resource('semestry', SemestrController::class);
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');
Route::get(
    '/wykladowcy/{id}/dostepnosc/create',
    [DostepnoscWykladowcyController::class, 'create']
)->name('dostepnosc.create');

Route::post(
    '/dostepnosc/store',
    [DostepnoscWykladowcyController::class, 'store']
)->name('dostepnosc.store');
Route::get(
    '/wykladowcy/{id}/dostepnosc',
    [DostepnoscWykladowcyController::class, 'index']
)->name('dostepnosc.index');
Route::get(
    '/dostepnosc/{id}/edit',
    [DostepnoscWykladowcyController::class, 'edit']
)->name('dostepnosc.edit');

Route::put(
    '/dostepnosc/{id}',
    [DostepnoscWykladowcyController::class, 'update']
)->name('dostepnosc.update');

Route::delete(
    '/dostepnosc/{id}',
    [DostepnoscWykladowcyController::class, 'destroy']
)->name('dostepnosc.destroy');
Route::get('/przedmioty/export-pdf', [PrzedmiotController::class, 'exportPdf'])
    ->name('przedmioty.export-pdf');
Route::resource('przedmioty', PrzedmiotController::class);
Route::get('/wykladowcy/{id}/plan', [WykladowcaController::class, 'plan'])
    ->name('wykladowcy.plan');
Route::get('/wykladowcy/{id}/plan/export-pdf', [WykladowcaController::class, 'exportPdf'])
    ->name('wykladowcy.plan.export-pdf');
Route::get('/wykladowcy/{id}/plan/export-ics', [WykladowcaController::class, 'exportIcs'])
    ->name('wykladowcy.plan.export-ics');
Route::get('/grupy/{id}/plan', [GrupaController::class, 'plan'])
    ->name('grupy.plan');
Route::get('/grupy/{id}/plan/export-pdf', [GrupaController::class, 'exportPdf'])
    ->name('grupy.plan.export-pdf');
Route::get('/grupy/{id}/plan/export-ics', [GrupaController::class, 'exportIcs'])
    ->name('grupy.plan.export-ics');
Route::get('/sale/{id}/plan', [SalaController::class, 'plan'])
    ->name('sale.plan');
Route::get('/sale/{id}/plan/export-pdf', [SalaController::class, 'exportPdf'])
    ->name('sale.plan.export-pdf');
Route::post(
    '/przedmioty/{id}/copy',
    [PrzedmiotController::class, 'copy']
)->name('przedmioty.copy');
Route::get('/konflikty', [KonfliktController::class, 'index'])->name('konflikty.index');
Route::get('/plan', [PublicPlanController::class, 'index'])->name('public.plan');
Route::get('/raporty/obciazenie', [RaportController::class, 'obciazenie'])->name('raporty.obciazenie');

