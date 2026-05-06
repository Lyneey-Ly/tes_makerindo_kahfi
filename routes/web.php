<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CrudController;


/*
|--------------------------------------------------------------------------
| Web Routes: Auth & Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/', [UserController::class, 'login'])->name('login');
Route::post('/postlogin', [UserController::class, 'postlogin'])->name('postlogin');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/register', [UserController::class, 'register'])->name('register');
Route::post('/postregister', [UserController::class, 'postregister'])->name('postregister');

Route::get('/home', [UserController::class, 'home'])->name('home');


Route::get('/pinjam.buku', [UserController::class, 'pinjam.buku'])->name('pinjam.buku');

Route::get('/kelolabuku', [CrudController::class, 'kelolabuku'])->name('kelolabuku');



Route::get('/tambah', [CrudController::class, 'tambah'])->name('tambah');
Route::post('/postbuku', [CrudController::class, 'postbuku'])->name('postbuku');

Route::get('/edit/{buku}', [CrudController::class, 'edit'])->name('edit');
Route::post('/postedit/{buku}', [CrudController::class, 'postedit'])->name('postedit');

Route::delete('/hapusbuku/{id}', [CrudController::class, 'hapusbuku'])->name('hapusbuku');