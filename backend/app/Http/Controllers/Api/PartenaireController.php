<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partenaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Contrôleur API pour la gestion des partenaires
 */
class PartenaireController extends Controller
{
    /**
     * Liste tous les partenaires avec filtres optionnels
     * 
     * GET /api/partenaires
     */
    public function index(Request $request)
    {
        $query = Partenaire::with(['projets']);

        // Filtre par type
        if ($request->has('type')) {
            $query->type($request->type);
        }

        // Filtre par pays
        if ($request->has('pays')) {
            $query->pays($request->pays);
        }

        // Tri alphabétique
        $query->orderBy('nom');

        // Pagination
        $perPage = $request->get('per_page', 15);
        $partenaires = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $partenaires
        ], 200);
    }

    /**
     * Affiche le détail d'un partenaire
     * 
     * GET /api/partenaires/{id}
     */
    public function show($id)
    {
        $partenaire = Partenaire::with(['projets'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $partenaire
        ], 200);
    }

    /**
     * Crée un nouveau partenaire
     * 
     * POST /api/partenaires
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'pays' => 'required|string|max:100',
            'site_web' => 'nullable|url|max:500',
            'type' => ['required', Rule::in(Partenaire::TYPES)],
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'projet_ids' => 'nullable|array',
            'projet_ids.*' => 'exists:projets,id',
        ]);

        // Gestion de l'upload du logo
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partenaires', 'public');
            $validated['logo'] = basename($logoPath);
        }

        $partenaire = Partenaire::create($validated);

        // Associer les projets
        if ($request->has('projet_ids')) {
            $partenaire->projets()->sync($request->projet_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Partenaire créé avec succès',
            'data' => $partenaire->fresh(['projets'])
        ], 201);
    }

    /**
     * Met à jour un partenaire existant
     * 
     * PUT /api/partenaires/{id}
     */
    public function update(Request $request, $id)
    {
        $partenaire = Partenaire::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'pays' => 'sometimes|required|string|max:100',
            'site_web' => 'nullable|url|max:500',
            'type' => ['sometimes', Rule::in(Partenaire::TYPES)],
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'projet_ids' => 'nullable|array',
            'projet_ids.*' => 'exists:projets,id',
        ]);

        // Gestion de l'upload du logo
        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo si il existe
            if ($partenaire->logo) {
                Storage::disk('public')->delete('partenaires/' . $partenaire->logo);
            }
            
            $logoPath = $request->file('logo')->store('partenaires', 'public');
            $validated['logo'] = basename($logoPath);
        }

        $partenaire->update($validated);

        // Mettre à jour les projets
        if ($request->has('projet_ids')) {
            $partenaire->projets()->sync($request->projet_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Partenaire mis à jour avec succès',
            'data' => $partenaire->fresh(['projets'])
        ], 200);
    }

    /**
     * Supprime un partenaire
     * 
     * DELETE /api/partenaires/{id}
     */
    public function destroy($id)
    {
        $partenaire = Partenaire::findOrFail($id);

        // Supprimer le logo si il existe
        if ($partenaire->logo) {
            Storage::disk('public')->delete('partenaires/' . $partenaire->logo);
        }

        $partenaire->delete();

        return response()->json([
            'success' => true,
            'message' => 'Partenaire supprimé avec succès'
        ], 200);
    }
}
