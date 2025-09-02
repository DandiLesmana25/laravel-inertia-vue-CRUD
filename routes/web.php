<?php

use App\Models\Post;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HaloController;
use App\Http\Controllers\ProductController;






Route::get('/', function () {
    return view('home', ['title' => 'home']);
});

Route::get('/about', function () {
    return view('about', ['nama' => 'ucup ganteng', 'title' => 'about']);
});

Route::get('/posts', function () {
    return view('posts', ['title' => 'blog', 'posts' => Post::all()]);
});

Route::get('/contact', function () {
    return view('contact', ['title' => 'contact ii']);
});

Route::get('/posts/{id}', function($id) {
  

 $post =  Post::find($id);

 return view('post', ['title' => 'Single Post', 'post' => $post]);
//  dd($post);
});



// product management
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');


// testing helo
Route::get('/halo', [HaloController::class, 'index']);


// buku management
Route::get('/buku', [BukuController::class, 'index'])->name('buku.index'); //show data
Route::post('/buku', [BukuController::class, 'store'])->name('buku.store'); //menyimpan data
Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit'); //edit data
Route::put('/buku/{id}/update', [BukuController::class, 'update'])->name('buku.update'); //update data
Route::delete('/buku/{id}/delete', [BukuController::class, 'destroy'])->name('buku.delete'); //delete data
