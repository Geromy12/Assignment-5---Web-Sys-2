<?php

use Illuminate\Support\Facades\Route;

Route::get('/evaluation', function () {
    return view('evaluation', ["name" => "Geromy", "prelim" => 82, "midterm" => 88, "final" => 77]);
});
