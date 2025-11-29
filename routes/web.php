

<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\TypeRealEstatesaController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\RealEstateController;
use App\Http\Middleware\ManagerMiddleware;



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::group([
    'controller' => AuthController::class,
], function () {
    Route::get('login', 'login')->name('login');
    Route::post('login', 'authenticate')->name('auth');
    Route::get('logout', 'logout')->name('logout');
    Route::get('register', 'register')->name('register');
    Route::post('signup', 'signup')->name('signup');
});

Route::group([
    'prefix' => 'dashboard',
    'middleware'=>[ManagerMiddleware::class]
], function () {
    Route::get('/', [ManagerController::class, 'index'])->name('manager.dashboard');
    
    Route::group([
        'prefix' => 'Users',
        'controller' => UserController::class,
    ], function () {
        Route::get('/', 'index')->name('users');
        Route::post('/store', 'store')->name('user.store');
        Route::get('/destroy/{user}', 'destroy')->name('user.destroy');
    });
    
    Route::group([
        'prefix' => 'images',
        'controller' => ImageController::class,
    ], function () {
        Route::get('/', 'index')->name('image.index');
        Route::post('/store', 'store')->name('image.store');
        Route::get('/destroy/{image}', 'destroy')->name('image.destroy');
    });
      
    Route::group([
        'prefix' => 'address',
        'controller' => AddressController::class,
    ], function () {
        Route::get('/', 'index')->name('address.index');
        Route::post('/store', 'store')->name('address.store');
        Route::post('/update/{address}', 'update')->name('address.update');
        Route::get('/destroy/{address}', 'destroy')->name('address.destroy');
    });
    Route::group([
        'prefix' => 'type',
        'controller' => TypeRealEstatesaController::class,
    ], function () {
        Route::get('/', 'index')->name('type.index');
        Route::post('/store', 'store')->name('type.store');
        Route::post('/update/{type}', 'update')->name('type.update');
        Route::get('/destroy/{type}', 'destroy')->name('type.destroy');
    });
    Route::group([
        'prefix' => 'feedback',
        'controller' => FeedbackController::class,
    ], function () {
        Route::get('/', 'index')->name('feedbacks.index');
        Route::post('/store', 'store')->name('feedbacks.store');
        Route::get('/destroy/{feedbacks}', 'destroy')->name('feedbacks.destroy');
    });
    Route::group([
        'prefix' => 'RealEstate',
        'controller' => RealEstateController::class,
    ], function () {
        Route::get('/', 'index')->name('RealEstate.index');
        Route::post('/store', 'store')->name('RealEstate.store');
        Route::get('/destroy/{feedbacks}', 'destroy')->name('RealEstate.destroy');
    });


});
// لوحة تحكم المالك
Route::get('/ownr', [OwnerController::class, 'dashboard'])->name('ownr.dashboard');
