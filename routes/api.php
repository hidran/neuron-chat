<?php
// Neuron chat endpoint for frontend UI
use App\Http\Controllers\ChatController;

Route::post('/chat', ChatController::class);
