<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/prototypes/qr-attendance');

Route::view('/prototypes/qr-attendance', 'prototypes.qr-attendance')
    ->name('prototypes.qr-attendance');

Route::view('/prototypes/fichas', 'prototypes.fichas')
    ->name('prototypes.fichas');

Route::view('/prototypes/apprentice', 'prototypes.apprentice')
    ->name('prototypes.apprentice');

Route::view('/prototypes/reports', 'prototypes.reports')
    ->name('prototypes.reports');
