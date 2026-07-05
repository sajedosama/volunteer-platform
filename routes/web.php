<?php

use Illuminate\Support\Facades\Route;// This is like importing in java we just get to class to use its methodes and attebures here


Route::get('/', function () {
    return view('home');
});

Route::get('/portfolio/{firstname}/{lastname}', function ($firstname, $lastname) {
    return $firstname ." ". $lastname;
});

Route::get('/test', function () {
    return "this is a test";
})->name("testpage");

Route::get('/portfolio', function () {
    return view('portfolio');
});

Route::prefix("portfolio")->group(function(){
    Route::get('/company', function () {
        return view('company');
    });
    Route::get('/organization', function () {
        return view('organization');
    });
});