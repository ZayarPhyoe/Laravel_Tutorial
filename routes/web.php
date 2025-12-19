<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Route::get('welcome/laravel', function () {
//     return "Welcome to Laravel Framework";
// });

// Route::get('/', function () {
//     $data = [
//         'key1' => 'value1',
//         'key2' => 'value2',
//         'key3' => 'value3',
//     ];
//     // return view('home', ['data' => $data]);
//     return view('home', compact('data'));
// });

// Route::get('contact', function(){
//     $data = [
//         'contact_key' => 'contact_value'
//     ];
//     return view('contact', compact('data'));
// });

// Route::get('about', function (){
//     $data = [
//         'about_key' => 'about_value'
//     ];
//     return view('about', compact('data'));
// });

Route::get('/', [HomeController::class, 'index']);
Route::get('about', [HomeController::class, 'about']);
Route::get('contact', [HomeController::class, 'contact']);
Route::get('menu', [HomeController::class, 'menu']);
