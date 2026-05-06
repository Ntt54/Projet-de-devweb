<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Contrôleur API pour la gestion des événements scientifiques
 */
class EvenementController extends Controller
{
    /**
     * Liste tous les événements avec filtres optionnels
     * 
     * GET /api/evenements
     */
    public function index(Request $request)
    {
        $query = Evenement::with(['intervenantsChercheurs']);

        // Filtre par type
        if ($request->has('type')) {
            $query->type($request->type);
        }

        // Filtre par état (à venir, archivés)
        if ($request->has('etat')) {
            switch ($request->etat) {
                case 'a_venir':
                    $query->aVenir();
                    break;
                case 'archives':
                    $query->archives();
                    break;
                default:
                    $query->nonArchives();
            }
        } else {
            // Par défaut, afficher seulement les non-archivés
            $query->nonArchives();
        }

        // Tri par date
        $sortBy = $request->get('sort', 'date_debut');
        $order = $request->get('order', 'asc');
        $query->orderBy($sortBy, $order);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $evenements = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $evenements
        ], 200);
    }

    /**
     * Affiche le détail d'un événement
     * 
     * GET /api/evenements/{id}
     */
    public function show($id)
    {
        $evenement = Evenement::with([
            'intervenantsChercheurs.axeRecherche'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $evenement
        ], 200);
    }

    /**
     * Crée un nouvel événement
     * 
     * POST /api/evenements
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre_fr' => 'required|string|max:500',
            'titre_en' => 'nullable|string|max:500',
            'type' => ['required', Rule::in(Evenement::TYPES)],
            'date_debut' => 'required|datetime',
            'date_fin' => 'nullable|datetime|after:date_debut',
            'lieu' => 'nullable|string|max:255',
            'programme_fr' => 'nullable|string',
            'programme_en' => 'nullable|string',
            'intervenants_externes' => 'nullable|array',
            'intervenants_externes.*' => 'string|max:255',
            'inscription_requise' => 'boolean',
            'lien_inscription' => 'nullable|url|max:500',
            'image' => 'nullable|image|max:2048',
            'archive' => 'boolean',
            'chercheur_ids' => 'nullable|array',
            'chercheur_ids.*' => 'exists:chercheurs,id',
        ]);

        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('evenements', 'public');
            $validated['image'] = basename($imagePath);
        }

        // Créer l'événement
        $evenement = Evenement::create($validated);

        // Associer les chercheurs intervenants
        if ($request->has('chercheur_ids')) {
            $evenement->intervenantsChercheurs()->sync($request->chercheur_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Événement créé avec succès',
            'data' => $evenement->fresh(['intervenantsChercheurs'])
        ], 201);
    }

    /**
     * Met à jour un événement existant
     * 
     * PUT /api/evenements/{id}
     */
    public function update(Request $request, $id)
    {
        $evenement = Evenement::findOrFail($id);

        $validated = $request->validate([
            'titre_fr' => 'sometimes|required|string|max:500',
            'titre_en' => 'nullable|string|max:500',
            'type' => ['sometimes', Rule::in(Evenement::TYPES)],
            'date_debut' => 'sometimes|required|datetime',
            'date_fin' => 'nullable|datetime|after:date_debut',
            'lieu' => 'nullable|string|max:255',
            'programme_fr' => 'nullable|string',
            'programme_en' => 'nullable|string',
            'intervenants_externes' => 'nullable|array',
            'intervenants_externes.*' => 'string|max:255',
            'inscription_requise' => 'boolean',
            'lien_inscription' => 'nullable|url|max:500',
            'image' => 'nullable|image|max:2048',
            'archive' => 'boolean',
            'chercheur_ids' => 'nullable|array',
            'chercheur_ids.*' => 'exists:chercheurs,id',
        ]);

        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($evenement->image) {
                Storage::disk('public')->delete('evenements/' . $evenement->image);
            }
            
            $imagePath = $request->file('image')->store('evenements', 'public');
            $validated['image'] = basename($imagePath);
        }

        $evenement->update($validated);

        // Mettre à jour les chercheurs intervenants
        if ($request->has('chercheur_ids')) {
            $evenement->intervenantsChercheurs()->sync($request->chercheur_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Événement mis à jour avec succès',
            'data' => $evenement->fresh(['intervenantsChercheurs'])
        ], 200);
    }

    /**
     * Supprime un événement
     * 
     * DELETE /api/evenements/{id}
     */
    public function destroy($id)
    {
        $evenement = Evenement::findOrFail($id);

        // Supprimer l'image si elle existe
        if ($evenement->image) {
            Storage::disk('public')->delete('evenements/' . $evenement->image);
        }

        $evenement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Événement supprimé avec succès'
        ], 200);
    }
}
