<?php

use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("pages.index");
})->name("home");


Route::get('/chatreport/{id}', "App\Modules\Admin\Chatreport\Controllers\ChatreportController@index")->where('id', "^\w{32}$")->name("admin.chatreport");


Route::fallback(fn() => redirect()->route("home"));
