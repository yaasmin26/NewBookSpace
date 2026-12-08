<?php

use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/books', function () {
    return view('books.index', [
        'categories' => Category::orderBy('category_name')->get(['id', 'category_name']),
    ]);
})->name('books.index');

Route::view('/categories', 'categories.index')->name('categories.index');
Route::view('/members', 'members.index')->name('members.index');
