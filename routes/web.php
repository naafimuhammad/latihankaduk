    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\ProdukController;
    use App\Http\Controllers\KomentarController;

    Route::get('/', [ProdukController::class,'index']);
    Route::get('/galeri',[ProdukController::class,'index']);
    Route::get('/home',[ProdukController::class,'home']);

    Route::get('/login',[AuthController::class,'login']);
    Route::post('/login',[AuthController::class,'loginPost']);

    Route::get('/register',[AuthController::class,'register']);
    Route::post('/register',[AuthController::class,'registerPost']);

    Route::get('/logout',[AuthController::class,'logout']);

    Route::get('/admin',[ProdukController::class,'admin']);

    Route::get('/produk/tambah',[ProdukController::class,'tambah']);
    Route::post('/produk/simpan',[ProdukController::class,'simpan']);

    Route::get('/produk/edit/{id}',[ProdukController::class,'edit']);
    Route::post('/produk/update/{id}',[ProdukController::class,'update']);

    Route::get('/produk/hapus/{id}',[ProdukController::class,'hapus']);

    Route::post('/komentar',[KomentarController::class,'simpan']);
    Route::get('/komentar/hapus/{id}',[KomentarController::class,'hapus']);