<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get("/", [HomeController::class,'index'])->name("home");
Route::get("/aboutx", [HomeController::class,'about'])->name("about");
Route::get("/projects", [HomeController::class,'projects'])->name("projects");
Route::get("/contact", [HomeController::class,'contact'])->name("contact");

// Route::view("/about","home.about");

