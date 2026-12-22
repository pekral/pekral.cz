<?php

use App\Mcp\Servers\AdminServer;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Facades\Mcp;

Route::domain((string) config('admin.domain'))->group(function (): void {
    Mcp::web('/mcp', AdminServer::class)
        ->middleware(['auth:sanctum', 'throttle:mcp'])
        ->name('admin.mcp');
});
