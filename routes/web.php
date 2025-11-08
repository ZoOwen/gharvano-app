<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Materials\Index as MaterialsIndex;
use App\Livewire\Products\Index as ProductsIndex;

use Maatwebsite\Excel\Facades\Excel;

use App\Exports\MaterialsExport;
use App\Exports\ProductsExport;



Route::get('/', App\Livewire\Dashboard\Index::class)->name('dashboard');
Route::get('/dashboard', App\Livewire\Dashboard\Index::class)->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/materials', MaterialsIndex::class)->name('materials.index');
Route::get('/products', ProductsIndex::class)->name('products.index');

// exceldopwnload
Route::get('/materials/export', function () {
    return Excel::download(new MaterialsExport, 'materials.xlsx');
});

Route::get('/products/export', function () {
    return Excel::download(new ProductsExport, 'products.xlsx');
});
require __DIR__.'/auth.php';
