<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::get("/test", function(){
    return [
        "test"=>1
    ];
});
Route::middleware('auth:sanctum')->group(function () {
    Route::resource('posts',PostController::class);
    Route::resource('user',UserController::class);
    Route::get('logout',[AuthController::class,'logout']);

});
Route::prefix('auth')->group(function(){
    // Route::get('/register',[AuthController::class,'register']);
    Route::post('/register',[AuthController::class,'registerAttempt']);
    // Route::get('login',[AuthController::class,'login']);
    Route::post('/login',[AuthController::class,'loginAttempt']);
});
Route::post("/test", function(Request $request){
    $validat = Validator::make($request->all(), [
        'name' => "required|min:5"
    ]);

    if($validat->fails()){
        return $validat->errors();
    }

    dd($request->file("file"));
});
