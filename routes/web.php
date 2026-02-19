<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/series', function () {
    $series = [
        'Jujutsu Kaizen',
        'The black list',
        'the office'
    ];

    $html = "<ul>";
    foreach ($series as $serie) {
        $html .= "<li>$serie</li>";
    }
    $html .= "</ul>";

    echo $html;
 
});
