<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

// TODO:
// - AlbumController
// - TrackController
// - ArtistController
// - FilterController


Route::get('/', function () {
    return view('welcome');
})->name('home');

// TODO: ==========
Route::middleware(['auth'])->group(function () {
    Route::get('/albums', [AlbumController::class, 'index'])->name('albums');
    Route::get('/tracks', [TrackController::class, 'index'])->name('tracks');
    Route::get('/artists', [ArtistController::class, 'index'])->name('artists');
    Route::get('/filters', [FilterController::class, 'index'])->name('filters');

});

// TODO:  API Routes for search
Route::prefix('api')->group(function () {
    Route::get('/search', [SearchController::class, 'search']);
});

/*******
 *
 *
 *
 *   TODO: Example Routes
 *
 *
 *
 * // routes/api.php
 * <?php
 *
 * use App\Http\Controllers\API\AlbumController;
 * use App\Http\Controllers\API\ArtistController;
 * use App\Http\Controllers\API\AuthController;
 * use App\Http\Controllers\API\PlaylistController;
 * use App\Http\Controllers\API\SearchController;
 * use App\Http\Controllers\API\TrackController;
 * use Illuminate\Support\Facades\Route;
 *
 * /*
 * |--------------------------------------------------------------------------
 * | API Routes
 * |--------------------------------------------------------------------------
 * /
 *
 * // Public Routes
 * Route::prefix('v1')->group(function () {
 * // Search
 * Route::get('/search', [SearchController::class, 'search'])
 * ->middleware('throttle:60,1');
 *
 * // Albums
 * Route::get('/albums', [AlbumController::class, 'index']);
 * Route::get('/albums/{album}', [AlbumController::class, 'show']);
 * Route::get('/albums/{album}/tracks', [AlbumController::class, 'tracks']);
 *
 * // Tracks
 * Route::get('/tracks/featured', [TrackController::class, 'featured']);
 * Route::get('/tracks/{track}', [TrackController::class, 'show']);
 *
 * // Artists
 * Route::get('/artists/featured', [ArtistController::class, 'featured']);
 * Route::get('/artists/{artist}', [ArtistController::class, 'show']);
 * Route::get('/artists/{artist}/albums', [ArtistController::class, 'albums']);
 * Route::get('/artists/{artist}/top-tracks', [ArtistController::class, 'topTracks']);
 *
 * // Authentication
 * Route::post('/auth/login', [AuthController::class, 'login']);
 * Route::post('/auth/register', [AuthController::class, 'register']);
 * Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
 * Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);
 * });
 *
 * // Protected Routes
 * Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
 * // Auth
 * Route::post('/auth/logout', [AuthController::class, 'logout']);
 * Route::get('/auth/me', [AuthController::class, 'me']);
 * Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
 * Route::put('/auth/password', [AuthController::class, 'updatePassword']);
 *
 * // Artist Following
 * Route::post('/artists/{artist}/follow', [ArtistController::class, 'follow']);
 * Route::delete('/artists/{artist}/unfollow', [ArtistController::class, 'unfollow']);
 *
 * // Playlists
 * Route::apiResource('playlists', PlaylistController::class);
 * Route::post('/playlists/{playlist}/tracks', [PlaylistController::class, 'addTrack']);
 * Route::delete('/playlists/{playlist}/tracks/{track}', [PlaylistController::class, 'removeTrack']);
 * Route::put('/playlists/{playlist}/tracks/reorder', [PlaylistController::class, 'reorderTracks']);
 *
 * // User Library
 * Route::get('/me/playlists', [PlaylistController::class, 'userPlaylists']);
 * Route::get('/me/following', [ArtistController::class, 'userFollowing']);
 * Route::get('/me/recently-played', [TrackController::class, 'userRecentlyPlayed']);
 *
 * // Track Interactions
 * Route::post('/tracks/{track}/play', [TrackController::class, 'recordPlay']);
 * Route::post('/tracks/{track}/like', [TrackController::class, 'like']);
 * Route::delete('/tracks/{track}/unlike', [TrackController::class, 'unlike']);
 * });
 *
 * // Admin Routes
 * Route::prefix('v1/admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
 * // Artists Management
 * Route::post('/artists', [ArtistController::class, 'store']);
 * Route::put('/artists/{artist}', [ArtistController::class, 'update']);
 * Route::delete('/artists/{artist}', [ArtistController::class, 'destroy']);
 * Route::post('/artists/{artist}/feature', [ArtistController::class, 'setFeatured']);
 *
 * // Albums Management
 * Route::post('/albums', [AlbumController::class, 'store']);
 * Route::put('/albums/{album}', [AlbumController::class, 'update']);
 * Route::delete('/albums/{album}', [AlbumController::class, 'destroy']);
 *
 * // Tracks Management
 * Route::post('/tracks', [TrackController::class, 'store']);
 * Route::put('/tracks/{track}', [TrackController::class, 'update']);
 * Route::delete('/tracks/{track}', [TrackController::class, 'destroy']);
 * Route::post('/tracks/{track}/feature', [TrackController::class, 'setFeatured']);
 *
 * // Analytics
 * Route::get('/analytics/plays', [AnalyticsController::class, 'plays']);
 * Route::get('/analytics/users', [AnalyticsController::class, 'users']);
 * Route::get('/analytics/popular-tracks', [AnalyticsController::class, 'popularTracks']);
 * Route::get('/analytics/popular-artists', [AnalyticsController::class, 'popularArtists']);
 * });
 *
 * // Fallback route for undefined routes
 * Route::fallback(function () {
 * return response()->json([
 * 'message' => 'Not Found. If error persists, contact info@tfnmusic.com'
 * ], 404);
 * });
 */
