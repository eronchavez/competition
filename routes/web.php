<?php

<<<<<<< HEAD
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Models\Company;
use Illuminate\Support\Facades\Route;



Route::get('/login', function () {
    return view('auth.login');
});
Route::post('/login',[LoginController::class, 'login']);



//Public facing 
Route::get('/verifyGTINs', function(){
    return view('publicProducts.verify');
});
Route::post('/verifyGTINs', [ProductController::class, 'verifyGTINs']);

//Products Json
Route::get('/products.json', [ProductController::class, 'getProductsJson']);
Route::get('/products/{product:gtin}.json', [ProductController::class, 'getProductJson']);


//Filter

Route::get('/', [ProductController::class, 'publicProducts']);
Route::get('/01/{product:gtin}', [ProductController::class, 'publicProduct']);






Route::middleware('auth401')->group(function(){

    Route::get('/companies/new', [CompanyController::class, 'create']);
    Route::delete('/categories/{category}/destroy', [CategoryController::class, 'destroy']);
    Route::get('/products/new', [ProductController::class, 'create']);


    //Route for logout
    Route::post('/logout',[LoginController::class, 'logout']);

    //Route for companies

    Route::get('/companies', [CompanyController::class, 'index']);
   
    Route::get('/companies/{company}', [CompanyController::class, 'show']);
  
    Route::post('/companies/store', [CompanyController::class, 'store']);
    Route::get('/companies/{company}/edit', [CompanyController::class, 'edit']);
    Route::put('/companies/{company}/update', [CompanyController::class, 'update']);
    Route::put('/companies/{company}/deactivate', [CompanyController::class, 'deactivate']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product:gtin}', [ProductController::class, 'show']);
    
    Route::post('/products/store', [ProductController::class, 'store']);
    Route::get('/products/{product:gtin}/edit', [ProductController::class, 'edit']);
    Route::put('/products/{product:gtin}/update', [ProductController::class, 'update']);
    Route::put('/products/{product:gtin}/changeImage', [ProductController::class, 'changeImage']);
    Route::put('/products/{product:gtin}/removeImage', [ProductController::class, 'removeImage']);
    Route::put('/products/{product:gtin}/hide', [ProductController::class, 'hide']);
    Route::delete('/products/{product:gtin}/destroy', [ProductController::class, 'destroy']);




    //Route for categories

    
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/new', [CategoryController::class, 'create']);
    Route::post('/categories/store', [CategoryController::class, 'store']);
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit']);
    Route::put('/categories/{category}/update', [CategoryController::class, 'update']);
    


=======
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
});

Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth.401')->group(function(){

    Route::post('logout', [LoginController::class, 'logout']);

    Route::get('/companies', [CompanyController::class, 'index']);

    Route::get('/companies/new', [CompanyController::class, 'create']);

    Route::post('/companies', [CompanyController::class, 'store']);

    Route::get('companies/{company}', [CompanyController::class, 'show']);

    Route::get('companies/{company}/edit', [CompanyController::class, 'edit']);

    Route::put('companies/{company}', [CompanyController::class, 'update']);

    Route::put('companies/{company}/deactivate', [CompanyController::class, 'deactivate']);


    // show all products
    Route::get('products', [ProductController::class, 'index']);
    Route::get('/products/new', [ProductController::class, 'create']);
    Route::get('products/{product:gtin}', [ProductController::class, 'show']);

   

    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product:gtin}/update-image', [ProductController::class, 'updateImage']);
    Route::put('/products/{product:gtin}/remove-image', [ProductController::class, 'removeImage']);
    Route::put('/products/{product:gtin}/hide', [ProductController::class, 'hideProduct']);
    Route::delete('/products/{product:gtin}/delete', [ProductController::class, 'destroy']);
    
>>>>>>> 2e220e3040973b2f4ae2d7785715ad4ae365d57d

});