<?php   

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArsipController;

Route::get('/arsips', [ArsipController::class, 'index']);
