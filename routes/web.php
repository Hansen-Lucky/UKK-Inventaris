<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LendingController;

Route::get('/', [AuthController::class, 'landing']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/dashboard', [AuthController::class, 'dashboard']);

Route::prefix('admin')->group(function () {

    Route::get('/categories', function () {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(CategoryController::class)->index();
    });

    Route::get('/categories/create', function () {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(CategoryController::class)->create();
    });

    Route::post('/categories', function () {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(CategoryController::class)->store(request());
    });

    Route::get('/categories/edit/{id}', function ($id) {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(CategoryController::class)->edit($id);
    });

    Route::post('/categories/update/{id}', function ($id) {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(CategoryController::class)->update(request(), $id);
    });

    Route::get('/categories/delete/{id}', function ($id) {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(CategoryController::class)->destroy($id);
    });

    Route::get('/items', function () {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(ItemController::class)->index();
    });

    Route::get('/items/create', function () {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(ItemController::class)->create();
    });

    Route::post('/items', function () {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(ItemController::class)->store(request());
    });

    Route::get('/items/edit/{id}', function ($id) {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(ItemController::class)->edit($id);
    });

    Route::post('/items/update/{id}', function ($id) {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(ItemController::class)->update(request(), $id);
    });

    Route::get('/items/delete/{id}', function ($id) {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(ItemController::class)->destroy($id);
    });

    Route::get('/items/lending/{id}', function ($id) {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(ItemController::class)->lending($id);
    });

    Route::get('/items/export', function () {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(ItemController::class)->export();
    });

    Route::get('/users/admin', function () {
        if (session('role') != 'admin') return redirect('/dashboard');
        return app(UserController::class)->admin();
    });

    Route::get('/users/staff', function () {
        if (!in_array(session('role'), ['admin', 'staff'])) return redirect('/dashboard');
        return app(UserController::class)->staff();
    });

    Route::get('/users/create', function () {
        if (!in_array(session('role'), ['admin', 'staff'])) return redirect('/dashboard');
        return app(UserController::class)->create();
    });

    Route::post('/users', function () {
        if (!in_array(session('role'), ['admin', 'staff'])) return redirect('/dashboard');
        return app(UserController::class)->store(request());
    });

    Route::get('/users/edit/{id}', function ($id) {
        if (!in_array(session('role'), ['admin', 'staff'])) return redirect('/dashboard');
        return app(UserController::class)->edit($id);
    });

    Route::post('/users/update/{id}', function ($id) {
        if (!in_array(session('role'), ['admin', 'staff'])) return redirect('/dashboard');
        return app(UserController::class)->update(request(), $id);
    });

    Route::get('/users/delete/{id}', function ($id) {
        if (!in_array(session('role'), ['admin', 'staff'])) return redirect('/dashboard');
        return app(UserController::class)->destroy($id);
    });

    Route::get('/users/reset/{id}', function ($id) {
        if (!in_array(session('role'), ['admin', 'staff'])) return redirect('/dashboard');
        return app(UserController::class)->resetPassword($id);
    });

    Route::get('/users/export/{role}', function ($role) {
        if (!in_array(session('role'), ['admin', 'staff'])) return redirect('/dashboard');
        return app(UserController::class)->export($role);
    });
});

Route::prefix('staff')->group(function () {

    Route::get('/items', function () {
        if (session('role') != 'staff') return redirect('/dashboard');
        return app(ItemController::class)->staffItems();
    });

    Route::get('/lending', function () {
        if (session('role') != 'staff') return redirect('/dashboard');
        return app(LendingController::class)->index();
    });

    Route::get('/lending/create', function () {
        if (session('role') != 'staff') return redirect('/dashboard');
        return app(LendingController::class)->create();
    });

    Route::post('/lending', function () {
        if (session('role') != 'staff') return redirect('/dashboard');
        return app(LendingController::class)->store(request());
    });

    Route::post('/lending/returned/{id}', function ($id) {
        if (session('role') != 'staff') return redirect('/dashboard');
        return app(LendingController::class)->returned(request(), $id);
    });

    Route::get('/lending/delete/{id}', function ($id) {
        if (session('role') != 'staff') return redirect('/dashboard');
        return app(LendingController::class)->destroy($id);
    });

    Route::get('/lending/export', function () {
        if (session('role') != 'staff') return redirect('/dashboard');
        return app(LendingController::class)->export();
    });

    Route::get('/users/edit', [UserController::class, 'editSelf']);
    Route::post('/users/update', [UserController::class, 'updateSelf']);
});
