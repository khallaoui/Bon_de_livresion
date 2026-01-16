<?php

use App\Http\Controllers\BonLiveraisonController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashbordController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\ListFactureController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('auth.login');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', [DashbordController::class,'logincontrole'])->middleware(['auth'])->name('dashboard');
Route::middleware('auth','role:admin')->group(function () {
    // Route:get('product/list',)
   
    Route::get('/dashboard/Admin', [ProductController::class, 'index'])->name('admin');
     Route::post('/dashboard/AddToList/{id}', [ProductController::class, 'addProductToSession'])->name('addToSession');
     Route::get('/dashboard/DeleteFromList/{id}', [ProductController::class, 'deleteProductFromSession'])->name('deleteFromSession');
     Route::get('/dashboard/bon_de_livraison', [ProductController::class, 'bon_de_livraison'])->name('bon_de_livraison');
   
//user
Route::get('/dashboard/Users', [UserController::class, 'index'])->name('user.show');
Route::post('/dashboard/User/Add', [UserController::class, 'add'])->name('user.add');
Route::delete('/dashboard/User/Delete/{id}', [UserController::class, 'destroy'])->name('user.destroy');
Route::post('/dashboard/User/update', [UserController::class, 'update'])->name('user.update');
// bon livraison

Route::get('/dashboard/Bon_De_Livraison', [ProductController::class, 'getBonDeLivresion'])->name('getbondelivresion');
Route::get('/dashboard/Bon_De_Livraison/download/{id}', [BonLiveraisonController::class, 'download'])->name('download');
Route::delete('/dashboard/Bon_De_Livraison/Delete/{id}', [BonLiveraisonController::class, 'destroy'])->name('bon_de_livraison.destroy');
Route::get('/dashboard/Bon_De_Livraison/edit/{id}', [BonLiveraisonController::class, 'edit'])->name('bon_de_livraison.edit');
Route::post('/dashboard/Bon_De_Livraison/Update/{id}', [BonLiveraisonController::class, 'update'])->name('bon_de_livraison.update');
Route::post('/dashboard/Bon_De_Livraison/Update/Product/{id}', [BonLiveraisonController::class, 'updateProduct'])->name('bon_de_livraison.updateProduct');

// add bon livraison 
Route::get('/dashboard/Bon_De_Livraison/add', [BonLiveraisonController::class, 'add'])->name('bon_de_livraison.add');
Route::get('/dashboard/Bon_De_Livraison/get-products-droit/{category_id}', [ProductController::class, 'getProductsDroit'])->name('admin.getProductsDroit');
Route::get('/dashboard/Bon_De_Livraison/get-products/{category_id}', [ProductController::class, 'getProducts'])->name('admin.getProducts');
Route::post('/dashboard/Bon_De_Livraison/addBonLivraison', [BonLiveraisonController::class, 'addBonLivraison'])->name('admin.addBonLivraison');


// factrure
Route::get('/dashboard/Facture', [FactureController::class, 'facture'])->name('admin.facture');
Route::post('/dashboard/Facture/Update', [FactureController::class, 'update'])->name('facture.update');
Route::get('/dashboard/Facture/download', [FactureController::class, 'download'])->name('facture.download');
Route::get('/dashboard/Bon_De_Livraison/pdf', [FactureController::class, 'pdf'])->name('pdf');
// listfacture
Route::get('/dashboard/Facture/List', [ListFactureController::class, 'indexfacture'])->name('listfacture');
Route::get('/dashboard/LisFacture/download/{id}', [ListFactureController::class, 'listdownload'])->name('list.download');
Route::delete('/dashboard/Facture/Delete/{id}', [ListFactureController::class, 'destroy'])->name('listfacture.destroy');
Route::post('/dashboard/LisFacture/update/{id}', [ListFactureController::class, 'update'])->name('listfacture.update');
// category crud
Route::get('/dashboard/Category', [CategoryController::class, 'index'])->name('admin.category');
Route::delete('/dashboard/Category/Delete/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
Route::post('/dashboard/Category/Add', [CategoryController::class, 'add'])->name('category.add');



// product crud 
Route::delete('/dashboard/Product/Delete/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
Route::post('/dashboard/Product/Add', [ProductController::class, 'add'])->name('product.add');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




// user
Route::middleware('auth','role:user')->group(function () {
    Route::get('/dashboard/User', [ProductController::class, 'user'])->name('user');
    Route::get('/get-products-droit/{category_id}', [ProductController::class, 'getProductsDroit'])->name('getProductsDroit');
    Route::get('get-products/{category_id}', [ProductController::class, 'getProducts'])->name('getProducts');
    Route::post('/dashboard/addBonLivraison', [BonLiveraisonController::class, 'addBonLivraison'])->name('addBonLivraison');
    Route::get('/dashboard/BonDelivraison/list', [BonLiveraisonController::class, 'livraisonUser'])->name('livraisonUser');
});

require __DIR__.'/auth.php';
