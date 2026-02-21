<?php

\Illuminate\Support\Facades\Route::get('/', function () { 
    return view('welcome'); 
})->name('login');

\Illuminate\Support\Facades\Route::get('/torneos', function () { 
    return view('torneos'); 
})->name('ir.torneos');

\Illuminate\Support\Facades\Route::get('/perfil', function () { 
    return view('perfil'); 
})->name('ir.perfil');

\Illuminate\Support\Facades\Route::get('/resultados', function () { 
    return view('resultados'); 
})->name('ir.resultados');

\Illuminate\Support\Facades\Route::get('/conocenos', function () { 
    return view('conocenos'); 
})->name('ir.conocenos');

\Illuminate\Support\Facades\Route::get('/vista-admin', function () { 
    return view('vistaadmin'); 
})->name('ir.admin');

\Illuminate\Support\Facades\Route::get('/vista-admin', function () { 
    return view('vistaadmin'); 
})->name('ir.admin');