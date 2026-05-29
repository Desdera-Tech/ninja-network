<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ninjas', function () {
    $ninjas = [
        ['name' => 'Ryu', 'skill' => 75, 'id' => '1'],
        ['name' => 'Ken', 'skill' => 45, 'id' => '2'],
        ['name' => 'Chun-Li', 'skill' => 68, 'id' => '3'],
    ];

    return view('ninjas.index', ['greeting' => 'Hello', 'ninjas' => $ninjas]);
});

Route::get('/ninjas/create', function () {
    return view('ninjas.create');
});

Route::get('/ninjas/{id}', function ($id) {
    // fetch record with id
    return view('ninjas.show', ['id' => $id]);
});
