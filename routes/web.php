<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::inertia('students', 'Students/Index')->name('students.index');
// Route::inertia('students', 'Students/Index', [

// 'abc'=> '123',
// 'bb' => 'bb',

// ]);

Route::get('students/{name?}/{last_name?}', function ($name = 'Guest', $last_name = 'User') {
    return Inertia::render('Students/Index', [
        'name' => $name,
        'last_name' => $last_name
        ]);
});

Route::fallback(function(){
    return Inertia::render('Errors/NotFound');
});