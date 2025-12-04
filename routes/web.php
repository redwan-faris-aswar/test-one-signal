<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return view('welcome');
});

// OneSignal Test Routes
Route::get('/notification-test', [NotificationController::class, 'index'])->name('notification.test');
Route::get('/tag-manager', function () {
    return view('tag-manager');
})->name('tag.manager');

// Debug endpoint to check configuration
Route::get('/debug-config', function () {
    return response()->json([
        'app_id' => config('one-signal.app_id'),
        'app_id_length' => strlen(config('one-signal.app_id') ?? ''),
        'app_id_type' => gettype(config('one-signal.app_id')),
        'authorize_length' => strlen(config('one-signal.authorize') ?? ''),
        'authorize_set' => !empty(config('one-signal.authorize')),
        'env_app_id' => env('ONE_SIGNAL_APP_ID'),
        'env_app_id_length' => strlen(env('ONE_SIGNAL_APP_ID') ?? ''),
    ]);
});
Route::post('/notification/send-to-all', [NotificationController::class, 'sendToAll'])->name('notification.sendToAll');
Route::post('/notification/send-to-user', [NotificationController::class, 'sendToUser'])->name('notification.sendToUser');
Route::post('/notification/send-with-data', [NotificationController::class, 'sendWithData'])->name('notification.sendWithData');
Route::get('/notification/devices', [NotificationController::class, 'getDevices'])->name('notification.devices');
Route::get('/notification/view/{id}', [NotificationController::class, 'viewNotification'])->name('notification.view');

// Tag Management Routes (API-like)
Route::get('/api/tags', [NotificationController::class, 'getAllTags'])->name('tags.index');
Route::post('/api/tags', [NotificationController::class, 'createTag'])->name('tags.create');
Route::put('/api/tags/{id}', [NotificationController::class, 'updateTag'])->name('tags.update');
Route::delete('/api/tags/{id}', [NotificationController::class, 'deleteTag'])->name('tags.delete');

// Player Tag Routes (API-like)
Route::post('/api/player/tags/assign', [NotificationController::class, 'assignTagToPlayer'])->name('player.tags.assign');
Route::post('/api/player/tags/remove', [NotificationController::class, 'removeTagFromPlayer'])->name('player.tags.remove');
Route::post('/api/player/tags/bulk-assign', [NotificationController::class, 'bulkAssignTags'])->name('player.tags.bulkAssign');
Route::get('/api/player/{playerId}/tags', [NotificationController::class, 'getPlayerTags'])->name('player.tags.get');

// Tag-based Notification Routes (API-like)  
Route::post('/api/notification/send-to-tag', [NotificationController::class, 'sendToTag'])->name('notification.sendToTag');
Route::post('/api/notification/send-to-multiple-tags', [NotificationController::class, 'sendToMultipleTags'])->name('notification.sendToMultipleTags');
