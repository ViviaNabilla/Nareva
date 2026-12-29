<?php
use App\Http\Controllers\Api\N8nCallbackController;
use Illuminate\Support\Facades\Route;

Route::post('/n8n/escalate', [N8nCallbackController::class, 'escalate'])->middleware('n8n.key');