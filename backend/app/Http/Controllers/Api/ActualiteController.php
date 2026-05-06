<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Contrôleur API pour la gestion des actualités
 */
class ActualiteController extends Controller
{
    /**
     * Liste toutes les actualités avec filtres optionnels
     * 
     * GET /api/actualites
     */
    public function index(Request $request)
    {
        $query = Actualite::with(['auteur']);

        // Filtre par catégorie
        if ($request->has('categorie')) {
            $query->categorie($request->categorie);
        }

        // Filtre visibilité (par défaut, seulement les visibles)
        if (!$request->user() || !$request->user()->isEditeur()) {
            $query->visibles();
        } elseif ($request->has('visible')) {
            $query->where('visible', filter_var($request->visible, FILTER_VALIDATE_BOOLEAN));
        }

        // Filtrer les actualités mises en avant
        if ($request->has('mis_en_avant')) {
            $query->misEnAvant();
        }

        // Tri par date de publication
        $query->recentes();

        // Pagination
        $perPage = $request->get('per_page', 15);
        $actualites = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $actualites
        ], 200);
    }

    /**
     * Affiche le détail d'une actualité
     * 
     * GET /api/actualites/{id}
     */
    public function show($id)
    {
        $actualite = Actualite::with(['auteur'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $actualite
        ], 200);
    }

    /**
     * Crée une nouvelle actualité
     * 
     * POST /api/actualites
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre_fr' => 'required|string|max:500',
            'titre_en' => 'nullable|string|max:500',
            'contenu_fr' => 'required|string',
            'contenu_en' => 'nullable|string',
            'categorie' => ['required', Rule::in(Actualite::CATEGORIES)],
            'auteur_id' => 'required|exists:users,id',
            'date_publication' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
            'visible' => 'boolean',
            'mis_en_avant' => 'boolean',
        ]);

        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('actualites', 'public');
            $validated['image'] = basename($imagePath);
        }

        $actualite = Actualite::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Actualité créée avec succès',
            'data' => $actualite->fresh(['auteur'])
        ], 201);
    }

    /**
     * Met à jour une actualité existante
     * 
     * PUT /api/actualites/{id}
     */
    public function update(Request $request, $id)
    {
        $actualite = Actualite::findOrFail($id);

        $validated = $request->validate([
            'titre_fr' => 'sometimes|required|string|max:500',
            'titre_en' => 'nullable|string|max:500',
            'contenu_fr' => 'sometimes|required|string',
            'contenu_en' => 'nullable|string',
            'categorie' => ['sometimes', Rule::in(Actualite::CATEGORIES)],
            'auteur_id' => 'sometimes|required|exists:users,id',
            'date_publication' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
            'visible' => 'boolean',
            'mis_en_avant' => 'boolean',
        ]);

        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($actualite->image) {
                Storage::disk('public')->delete('actualites/' . $actualite->image);
            }
            
            $imagePath = $request->file('image')->store('actualites', 'public');
            $validated['image'] = basename($imagePath);
        }

        $actualite->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Actualité mise à jour avec succès',
            'data' => $actualite->fresh(['auteur'])
        ], 200);
    }

    /**
     * Supprime une actualité
     * 
     * DELETE /api/actualites/{id}
     */
    public function destroy($id)
    {
        $actualite = Actualite::findOrFail($id);

        // Supprimer l'image si elle existe
        if ($actualite->image) {
            Storage::disk('public')->delete('actualites/' . $actualite->image);
        }

        $actualite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Actualité supprimée avec succès'
        ], 200);
    }
}
