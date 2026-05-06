<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChercheurController;
use App\Http\Controllers\Api\PublicationController;
use App\Http\Controllers\Api\ProjetController;
use App\Http\Controllers\Api\EvenementController;
use App\Http\Controllers\Api\ActualiteController;
use App\Http\Controllers\Api\PartenaireController;
use App\Http\Controllers\Api\AxeRechercheController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\NewsletterController;

/*
|--------------------------------------------------------------------------
| API Routes - Laboratoire de Recherche IUT Fotso Victor
|--------------------------------------------------------------------------
|
| Toutes les routes API pour le site du laboratoire.
| Les routes sont protégées par des middlewares d'authentification et de rôle.
|
*/

// =============================================================================
// ROUTES PUBLIQUES (sans authentification)
// =============================================================================

// Recherche globale
Route::get('/search', [SearchController::class, 'search']);

// Newsletter (abonnement/désabonnement)
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe']);

// Axes de recherche (lecture seule)
Route::get('/axes', [AxeRechercheController::class, 'index']);
Route::get('/axes/{id}', [AxeRechercheController::class, 'show']);

// Chercheurs (lecture seule)
Route::get('/chercheurs', [ChercheurController::class, 'index']);
Route::get('/chercheurs/{id}', [ChercheurController::class, 'show']);

// Publications (lecture seule)
Route::get('/publications', [PublicationController::class, 'index']);
Route::get('/publications/{id}', [PublicationController::class, 'show']);
Route::get('/publications/search', [PublicationController::class, 'search']);

// Projets (lecture seule)
Route::get('/projets', [ProjetController::class, 'index']);
Route::get('/projets/{id}', [ProjetController::class, 'show']);

// Événements (lecture seule)
Route::get('/evenements', [EvenementController::class, 'index']);
Route::get('/evenements/{id}', [EvenementController::class, 'show']);

// Actualités (lecture seule)
Route::get('/actualites', [ActualiteController::class, 'index']);
Route::get('/actualites/{id}', [ActualiteController::class, 'show']);

// Partenaires (lecture seule)
Route::get('/partenaires', [PartenaireController::class, 'index']);
Route::get('/partenaires/{id}', [PartenaireController::class, 'show']);

// =============================================================================
// ROUTES D'AUTHENTIFICATION
// =============================================================================

Route::prefix('auth')->group(function () {
    // Public
    Route::post('/login', [AuthController::class, 'login']);
    
    // Protégées par JWT
    Route::middleware(['jwt.auth'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/password', [AuthController::class, 'updatePassword']);
    });
});

// =============================================================================
// ROUTES PROTÉGÉES (nécessitent authentification)
// =============================================================================

Route::middleware(['jwt.auth'])->group(function () {

    // -------------------------------------------------------------------------
    // Gestion des chercheurs
    // Admin/Editeur: create, update | Admin only: delete
    // -------------------------------------------------------------------------
    Route::middleware(['role:ADMIN,EDITEUR'])->group(function () {
        Route::post('/chercheurs', [ChercheurController::class, 'store']);
        Route::put('/chercheurs/{id}', [ChercheurController::class, 'update']);
    });
    Route::middleware(['role:ADMIN'])->group(function () {
        Route::delete('/chercheurs/{id}', [ChercheurController::class, 'destroy']);
    });

    // -------------------------------------------------------------------------
    // Gestion des publications
    // Admin/Editeur: create, update | Admin only: delete
    // -------------------------------------------------------------------------
    Route::middleware(['role:ADMIN,EDITEUR'])->group(function () {
        Route::post('/publications', [PublicationController::class, 'store']);
        Route::put('/publications/{id}', [PublicationController::class, 'update']);
        Route::get('/publications/{id}/download', [PublicationController::class, 'download']);
    });
    Route::middleware(['role:ADMIN'])->group(function () {
        Route::delete('/publications/{id}', [PublicationController::class, 'destroy']);
    });

    // -------------------------------------------------------------------------
    // Gestion des projets
    // Admin/Editeur: CRUD complet
    // -------------------------------------------------------------------------
    Route::middleware(['role:ADMIN,EDITEUR'])->group(function () {
        Route::post('/projets', [ProjetController::class, 'store']);
        Route::put('/projets/{id}', [ProjetController::class, 'update']);
        Route::delete('/projets/{id}', [ProjetController::class, 'destroy']);
    });

    // -------------------------------------------------------------------------
    // Gestion des événements
    // Admin/Editeur: CRUD complet
    // -------------------------------------------------------------------------
    Route::middleware(['role:ADMIN,EDITEUR'])->group(function () {
        Route::post('/evenements', [EvenementController::class, 'store']);
        Route::put('/evenements/{id}', [EvenementController::class, 'update']);
        Route::delete('/evenements/{id}', [EvenementController::class, 'destroy']);
    });

    // -------------------------------------------------------------------------
    // Gestion des actualités
    // Admin/Editeur: CRUD complet
    // -------------------------------------------------------------------------
    Route::middleware(['role:ADMIN,EDITEUR'])->group(function () {
        Route::post('/actualites', [ActualiteController::class, 'store']);
        Route::put('/actualites/{id}', [ActualiteController::class, 'update']);
        Route::delete('/actualites/{id}', [ActualiteController::class, 'destroy']);
    });

    // -------------------------------------------------------------------------
    // Gestion des partenaires
    // Admin only: CRUD complet
    // -------------------------------------------------------------------------
    Route::middleware(['role:ADMIN'])->group(function () {
        Route::post('/partenaires', [PartenaireController::class, 'store']);
        Route::put('/partenaires/{id}', [PartenaireController::class, 'update']);
        Route::delete('/partenaires/{id}', [PartenaireController::class, 'destroy']);
    });

    // -------------------------------------------------------------------------
    // Gestion des axes de recherche
    // Admin only: CRUD complet
    // -------------------------------------------------------------------------
    Route::middleware(['role:ADMIN'])->group(function () {
        Route::post('/axes', [AxeRechercheController::class, 'store']);
        Route::put('/axes/{id}', [AxeRechercheController::class, 'update']);
        Route::delete('/axes/{id}', [AxeRechercheController::class, 'destroy']);
    });

    // -------------------------------------------------------------------------
    // Gestion des utilisateurs (Admin uniquement)
    // -------------------------------------------------------------------------
    Route::middleware(['role:ADMIN'])->group(function () {
        Route::post('/auth/register', [AuthController::class, 'register']);
        
        // Newsletter admin routes
        Route::get('/newsletter/subscribers', [NewsletterController::class, 'subscribers']);
        Route::get('/newsletter/export', [NewsletterController::class, 'export']);
    });
});
