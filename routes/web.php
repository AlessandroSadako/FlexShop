<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RevisorController;

// HOME
Route::get('/', [PublicController::class, "home"])->name("home");
// ARTICLES
Route::get('/article/create', [ArticleController::class, "create"])->name("article.create")->middleware("auth");
Route::get('/article/index', [ArticleController::class, "index"])->name("article.index");
Route::get('/article/show/{article}', [ArticleController::class, "show"])->name("article.show");
Route::get('/article/byCategory/{category}', [ArticleController::class, "byCategory"])->name("article.byCategory");
// REVISORI
Route::get("/revisor/index", [RevisorController::class, "index"])->name("revisor.index")->middleware('isRevisor')->middleware('auth');
Route::patch("/revisor/accept/{article}", [RevisorController::class, "accept"])->name("revisor.accept");
Route::patch("/revisor/reject/{article}", [RevisorController::class, "reject"])->name("revisor.reject");
Route::get("/revisor/make/{user}", [RevisorController::class, "revisorMake"])->name("revisor.make");
Route::patch('/revisor/undo-last', [RevisorController::class, 'undoLast'])->name('revisor.undoLast');
// MAIL
Route::get("/revisor/request", [MailController::class, "revisorRequest"])->name("revisor.request")->middleware("auth");
Route::post("/revisor/request/submit", [MailController::class, "revisorSubmit"])->name("revisor.submit");
// SEARCH
Route::get('/article/search', [PublicController::class, "search"])->name("article.search");
// LANGUAGE
Route::post('/lingua/{lang}', [PublicController::class, 'setLanguage'])->name('setLocale');
