<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinalsController;

Route::prefix('finals')->group(function () {

    // Authors
    Route::get('', [FinalsController::class, 'viewUsers']);
    Route::get('/authors', [FinalsController::class, 'viewUsers'])->name('view');
    Route::get('/authors/create', [FinalsController::class, 'addUser'])->name('addUser');
    Route::post('/authors', [FinalsController::class, 'add'])->name('add');
    Route::get('/authors/{id}/edit', [FinalsController::class, 'editUser'])->name('editUser');
    Route::put('/authors/{id}', [FinalsController::class, 'updateAuthor'])->name('edit');
    Route::delete('/authors/{id}', [FinalsController::class, 'deleteAuthor'])->name('author.delete');

    // Blogs & Comments
    Route::get('/new', [FinalsController::class, 'new'])->name('create');
    Route::post('/new', [FinalsController::class, 'newblog'])->name('new.blog');
    Route::get('/blog', [FinalsController::class, 'blog'])->name('blogs');
    Route::get('/blog/{blog_no}', [FinalsController::class, 'show'])->name('blogs.show');
    Route::get('/blogs/{blog_no}/edit', [FinalsController::class, 'edit'])->name('blogs.edit');
    Route::put('/blogs/{blog_no}', [FinalsController::class, 'update'])->name('blogs.update');
    Route::delete('/blog/{id}', [FinalsController::class, 'deleteBlog'])->name('blogs.delete');
    Route::post('/blog/{blog_no}/comments', [FinalsController::class, 'storeComment'])->name('blogs.comments.store');

    // Trash (restore and force delete where {type} is "users" or "blogs")
    Route::get('/trash', [FinalsController::class, 'trash'])->name('trash');
    Route::post('/trash/{type}/{id}/restore', [FinalsController::class, 'restore'])
        ->whereIn('type', ['users', 'blogs'])
        ->name('trash.restore');
    Route::delete('/trash/{type}/{id}', [FinalsController::class, 'forceDelete'])
        ->whereIn('type', ['users', 'blogs'])
        ->name('trash.force');

});

Route::fallback(function () {
    return "<center>
        <h1>404</h1>
        <p>PAGE NOT FOUND!</p>
        <img src=\"/storage/photos/bulbasaur.gif\">
    </center>";
});