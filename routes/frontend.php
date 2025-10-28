<?php

use App\Http\Controllers\BandwidthController;
use App\Http\Controllers\Frontend\Page\PageController;
use App\Http\Controllers\LowBandwidthController;
use Illuminate\Support\Facades\Route;

Route::group(['as' => 'frontend.', 'middleware' => ['uniqueVisitorCount']], function () {


    Route::get('/bulletin/{slug}/{id}', [PageController::class, 'show'])->name('bulletin.show');

    Route::get('/download/{id}', [PageController::class, 'download'])->name('documents.download');

    Route::get('/projects/regular-project/project_desc/{projectId}', [PageController::class, 'render'])->name('project_desc');

    Route::get('/projects/special-project/project_desc/{projectId}', [PageController::class, 'render'])->name('project_desc');

    Route::get('/publication/press-release/{id}', [PageController::class, 'render'])->name('pdf');

    Route::get('/publication/notice/{id}', [PageController::class, 'render'])->name('pdf');

    Route::get('/publication/news/{id}', [PageController::class, 'render'])->name('pdf');

    Route::get('/bulletin/{id}', [PageController::class, 'render'])->name('pdf');

    Route::get('/team/{id}', [PageController::class, 'render'])->name('team');

    Route::get('/about/{slug}', [PageController::class, 'render'])->name('about');

    Route::get('/about/gallery/{id}', [PageController::class, 'render'])->name('gallery');

    Route::get('/{path}', [PageController::class, 'render'])->where('path', '.*')->name('page');

    Route::get('/', [PageController::class, 'render'])->name('home');
    Route::post('/search-get-results', [PageController::class, 'searchGetResults'])->name('search.get.results');
    Route::post('/get-search-details', [PageController::class, 'getSearchDetails'])->name('get.search.details');
    Route::post('/feedback/form', [PageController::class, 'feedbackForm'])->name('feedback.form');
});

Route::post('/low-bandwidth/toggle', [LowBandwidthController::class, 'toggle'])->name('low-bandwidth.toggle');
