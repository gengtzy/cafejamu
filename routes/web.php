<?php

use Illuminate\Http\Request;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

use App\Models\Menu;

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


Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login-proses', [LoginController::class, 'login_proses'])->name('login-proses');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Route Admin
Route::group(['prefix' => 'admin', 'middleware' => ['auth'], 'as' =>  'admin.'] , function (){
    // Route::get('/akuadmin', [HomeController::class, 'akuadmin'])->name('akuadmin');
    Route::get('/akuadmin', [AdminController::class, 'akuadmin'])->name('akuadmin');
    Route::get('/data-count', [AdminController::class, 'getDataCounts']);
    
    Route::get('/adminuser', [AdminController::class, 'adminuser'])->name('adminuser');
    Route::get('/create', [AdminController::class, 'create'])->name('adminuser.create');
    Route::post('/store', [AdminController::class, 'store'])->name('adminuser.store');
    Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('adminuser.edit');
    Route::put('/update/{id}', [AdminController::class, 'update'])->name('adminuser.update');
    Route::delete('/delete/{id}', [AdminController::class, 'delete'])->name('adminuser.delete');
    
    Route::get('/varian', [AdminController::class, 'varian'])->name('varian');
    Route::get('/createvarian', [AdminController::class, 'createvarian'])->name('createvarian');
    Route::post('/add_varian', [AdminController::class, 'add_varian'])->name('add_varian');
    Route::delete('/deletevarian/{id}', [AdminController::class, 'deletevarian'])->name('deletevarian');
    
    Route::get('/promo', [AdminController::class, 'promo'])->name('promo');
    Route::get('/createpromo', [AdminController::class, 'createpromo'])->name('createpromo');
    Route::post('/add_promo', [AdminController::class, 'add_promo'])->name('add_promo');
    Route::get('/editpromo/{id}', [AdminController::class, 'editpromo'])->name('editpromo');
    Route::put('/updatepromo/{id}', [AdminController::class, 'updatepromo'])->name('updatepromo');
    Route::delete('/deletepromo/{id}', [AdminController::class, 'deletepromo'])->name('deletepromo');
    
    Route::get('/menuu', [AdminController::class, 'menuu'])->name('menuu');
    Route::get('/createmenu', [AdminController::class, 'createmenu'])->name('createmenu');
    Route::post('/add_menu', [AdminController::class, 'add_menu'])->name('add_menu');
    Route::get('/editmenu/{id}', [AdminController::class, 'editmenu'])->name('editmenu');
    Route::put('/updatemenu/{id}', [AdminController::class, 'updatemenu'])->name('updatemenu');
    Route::delete('/deletemenu/{id}', [AdminController::class, 'deletemenu'])->name('deletemenu');
});


// Route Home
Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/team', [HomeController::class, 'team']);

Route::get('/outlet', [HomeController::class, 'outlet']);

Route::get('/downloadapk', [HomeController::class, 'downloadapk']);

Route::get('/menu', [HomeController::class, 'menu']);

Route::get('/manfaat', [HomeController::class, 'manfaat']);

Route::post('/kirim', [HomeController::class, 'kirimWA'])->name('kirimWA');

Route::get('/getPrice', function (Request $request) {
    $name = $request->input('name');
    $menu = Menu::where('nama', $name)->first();
    if ($menu) {
        return response()->json(['price' => $menu->harga]); // Mengambil harga dari kolom 'harga'
    } else {
        return response()->json(['price' => 0]);
    }
});







