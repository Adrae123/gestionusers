<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
route::get('/',[HomeController::class,'index']);
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
route::get('/home',[AdminController::class,'index']);
//route::get('/category_page',[AdminController::class,'category_page']);
//route::post('/add_category',[AdminController::class,'add_category']);
//route::get('/cat_delete/{id}',[AdminController::class,'cat_delete']);
//route::get('/edit_category/{id}',[AdminController::class,'edit_category']);
//route::post('/update_category/{id}',[AdminController::class,'update_category']);
route::get('/add_user',[AdminController::class,'add_user']);
route::post('/store_user',[AdminController::class,'store_user']);
route::get('/show_user',[AdminController::class,'show_user']);
route::get('/user_delete/{id}',[AdminController::class,'user_delete']);
//route::put('/user_update/{id}',[AdminController::class,'user_update']);
// Route pour afficher le formulaire de modification (GET)
Route::get('/edit/{id}', [AdminController::class, 'edit']);

// Route pour traiter la soumission du formulaire de modification (PUT)
//Route::post('/update_user/{id}', [AdminController::class, 'update_user']);
//Route::put('/update_user/{id}', [AdminController::class, 'update_user']);
Route::put('/update/{id}', [AdminController::class, 'update'])->name('update_user');
Route::get('/dash',[AdminController::class,'dash']);
