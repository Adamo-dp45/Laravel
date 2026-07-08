<?php

use App\Http\Controllers\Api\ConversationsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::get('/customer', function (Request $request) {
    return 'Hello';
})->middleware('api:token'); // 'api:token' un alias du 'ApiCustomMiddleware'

// -- Sanctom
Route::get('/sanctom', function (Request $request) {
    return 'Hello sanctom';
})->middleware('auth:sanctum');

// -- Scopes passport
Route::get('/hello', function (Request $request) {
    return 'Bonjour';
})->middleware(['auth:api', 'scope:hello']); // Ou 'scopes:hello,goodbye..' si on met sans 's' ça signifie qu'il faudra au moins un de ces groupes

Route::get('/goodbye', function (Request $request) {
    return 'Au revoir';
})->middleware(['auth:api', 'scope:goodbye']);

// --- Messagerie interne --- //
Route::get('/conversations', [ConversationsController::class, 'index'])->middleware('auth:sanctum');
Route::get('/conversations/{user}', [ConversationsController::class, 'show'])->name('conversations.show')->middleware('can:talkTo,user'); // 'talkTo' vient du 'UserPolicy'
Route::post('/conversations/{user}', [ConversationsController::class, 'store'])->middleware('can:talkTo,user');