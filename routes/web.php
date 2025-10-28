<?php

use Illuminate\Support\Facades\Route;


define('PAGINATE', 15);


Route::get('/config', function () {
    return getConfig('cms-title');
});

Route::prefix('api')->group(function () {
    include_once('api.php');;
});


include_once('backend.php');
include_once('frontend.php');
