<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CompanyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get("categories", [CategoryController::class,"categories"]);
Route::post("category/store",[CategoryController::class,"category_store"]);
Route::delete("category/delete/{id}",[CategoryController::class,"category_delete"]);
Route::patch("category/edit/{id}",[CategoryController::class,"category_update"]);

Route::get("company", [CompanyController::class,"company"]);
Route::delete("company/delete/{id}",[CompanyController::class,"delete"]);
Route::post("company/store",[CompanyController::class,"store"]);
Route::put("company/edit/{id}",[CompanyController::class,"update"]);

Route::post("article/create",[ArticleController::class,"article_store"]);
Route::delete("article/delete/{id}",[ArticleController::class,"article_delete"]);
Route::get("article",[ArticleController::class,"article"]);
Route::get("tranding/article",[ApiController::class,"tranding_article"]);
Route::get("first/article" , [ApiController::class,"first_article"]);
Route::get("latest/article" , [ApiController::class,"latest_article"]);
Route::get("latest/articles",[ApiController::class,"latest_articles"]);

Route::post("register",[AuthController::class,"register"]);
Route::post("login",[AuthController::class, "login"]);
Route::post("logout",[AuthController::class,"logout"])->middleware('auth:sanctum');
