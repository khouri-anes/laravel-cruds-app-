<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\product;



Route::get('/', [ProductController::class,'index']);


// Route::get('/', function () {
//     $product = Product::all(); // or some data
//     return view('products.product', compact('product'));
// });


Route::post('/products',[ProductController::class,'store'])->name('products.store');
Route::post('/productdef',[ProductController::class,'storedefault'])->name('products.storedef');

Route::patch('/productupdate/{product}',[ProductController::class,'update'])->name('products.update');
Route::delete('/productupdate/{product}',[ProductController::class,'destroy'])->name('products.destroy');
