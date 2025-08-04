<?php   

use \
use App\Http\Controllers\ArsipController;

Route::get('/arsips', [ArsipController::class, 'index']);
