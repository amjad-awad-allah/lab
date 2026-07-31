<?php

use App\Http\Controllers\CubeController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TestGroupController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CubeController::class, 'index'])->name('cubes.index');

Route::post('/cubes/compare', [CubeController::class, 'compare'])->name('cubes.compare');

Route::resource('cubes', CubeController::class)->except(['create', 'edit']);

Route::resource('test-groups', TestGroupController::class)->names('test_groups')->except(['index', 'create', 'edit']);

Route::put('/tests/{test}', [TestController::class, 'update'])->name('tests.update');
Route::delete('/test-images/{image}', [TestController::class, 'destroyImage'])->name('test_images.destroy');

// Export Routes
Route::get('/export/excel', [ExportController::class, 'exportExcel'])->name('export.excel');
Route::get('/export/csv', [ExportController::class, 'exportCsv'])->name('export.csv');
Route::get('/export/pdf/group/{testGroup}', [ExportController::class, 'exportPdfGroup'])->name('export.pdf.group');
Route::get('/export/pdf/cube/{cube}', [ExportController::class, 'exportPdfCube'])->name('export.pdf.cube');
