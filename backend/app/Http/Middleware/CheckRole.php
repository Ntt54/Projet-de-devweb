<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pour vérifier le rôle de l'utilisateur
 * Utilisé pour restreindre l'accès aux routes selon les permissions
 */
class CheckRole
{
    /**
     * Rôles autorisés pour accéder à la route
     */
    protected $allowedRoles = [];

    /**
     * Constructeur - initialise les rôles autorisés
     *
     * @param array $allowedRoles
     */
    public function __construct(array $allowedRoles = [])
    {
        $this->allowedRoles = $allowedRoles;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Si aucun rôle spécifié dans la route, utiliser ceux du constructeur
        if (!empty($roles)) {
            $this->allowedRoles = $roles;
        }

        $user = $request->user();

        // Vérifier si l'utilisateur est authentifié
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié'
            ], 401);
        }

        // Vérifier si l'utilisateur est actif
        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Compte utilisateur désactivé'
            ], 403);
        }

        // Vérifier si le rôle de l'utilisateur est autorisé
        if (!in_array($user->role, $this->allowedRoles)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Rôle insuffisant.'
            ], 403);
        }

        return $next($request);
    }
}
