<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MuralInspectionController;
use App\Http\Controllers\MuralInspectionReportsController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('muralinspection', MuralInspectionController::class);

Route::get('reports/index', [MuralInspectionReportsController::class, 'index'])
    -> name('reports.index');

Route::get('reports/pdf', [MuralInspectionReportsController::class, 'ExportPDF'])
    -> name('reports.exportpdf');

// LARAVEL BREEZE
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
