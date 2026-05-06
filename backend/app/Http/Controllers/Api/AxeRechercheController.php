<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AxeRecherche;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Contrôleur API pour la gestion des axes de recherche
 */
class AxeRechercheController extends Controller
{
    /**
     * Liste tous les axes de recherche
     * 
     * GET /api/axes
     */
    public function index(Request $request)
    {
        $query = AxeRecherche::with(['responsable', 'chercheurs']);

        // Tri alphabétique
        $query->orderBy('titre_fr');

        // Pagination
        $perPage = $request->get('per_page', 15);
        $axes = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $axes
        ], 200);
    }

    /**
     * Affiche le détail d'un axe de recherche
     * 
     * GET /api/axes/{id}
     */
    public function show($id)
    {
        $axe = AxeRecherche::with([
            'responsable',
            'chercheurs',
            'publications',
            'projets'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $axe
        ], 200);
    }

    /**
     * Crée un nouvel axe de recherche
     * 
     * POST /api/axes
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre_fr' => 'required|string|max:255',
            'titre_en' => 'nullable|string|max:255',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'icone' => 'nullable|string|max:255',
            'responsable_id' => 'nullable|exists:chercheurs,id',
        ]);

        $axe = AxeRecherche::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Axe de recherche créé avec succès',
            'data' => $axe->fresh(['responsable'])
        ], 201);
    }

    /**
     * Met à jour un axe de recherche existant
     * 
     * PUT /api/axes/{id}
     */
    public function update(Request $request, $id)
    {
        $axe = AxeRecherche::findOrFail($id);

        $validated = $request->validate([
            'titre_fr' => 'sometimes|required|string|max:255',
            'titre_en' => 'nullable|string|max:255',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'icone' => 'nullable|string|max:255',
            'responsable_id' => 'nullable|exists:chercheurs,id',
        ]);

        $axe->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Axe de recherche mis à jour avec succès',
            'data' => $axe->fresh(['responsable'])
        ], 200);
    }

    /**
     * Supprime un axe de recherche
     * 
     * DELETE /api/axes/{id}
     */
    public function destroy($id)
    {
        $axe = AxeRecherche::findOrFail($id);
        $axe->delete();

        return response()->json([
            'success' => true,
            'message' => 'Axe de recherche supprimé avec succès'
        ], 200);
    }
}
