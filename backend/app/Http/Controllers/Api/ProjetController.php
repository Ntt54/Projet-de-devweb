<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Contrôleur API pour la gestion des projets de recherche
 */
class ProjetController extends Controller
{
    /**
     * Liste tous les projets avec filtres optionnels
     * 
     * GET /api/projets
     */
    public function index(Request $request)
    {
        $query = Projet::with(['axeRecherche', 'chercheurs', 'partenaires']);

        // Filtre par statut
        if ($request->has('statut')) {
            $query->statut($request->statut);
        }

        // Filtre par axe de recherche
        if ($request->has('axe_id')) {
            $query->axe($request->axe_id);
        }

        // Filtre par période (en cours, à venir, terminé)
        if ($request->has('periode')) {
            switch ($request->periode) {
                case 'en_cours':
                    $query->enCours();
                    break;
                case 'a_venir':
                    $query->aVenir();
                    break;
                case 'termine':
                    $query->termine();
                    break;
            }
        }

        // Filtre visibilité
        if (!$request->user() || !$request->user()->isEditeur()) {
            $query->visibles();
        } elseif ($request->has('visible')) {
            $query->where('visible', filter_var($request->visible, FILTER_VALIDATE_BOOLEAN));
        }

        // Tri par date
        $sortBy = $request->get('sort', 'date_debut');
        $order = $request->get('order', 'desc');
        $query->orderBy($sortBy, $order);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $projets = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $projets
        ], 200);
    }

    /**
     * Affiche le détail d'un projet
     * 
     * GET /api/projets/{id}
     */
    public function show($id)
    {
        $projet = Projet::with([
            'axeRecherche.responsable',
            'chercheurs.axeRecherche',
            'partenaires'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $projet
        ], 200);
    }

    /**
     * Crée un nouveau projet
     * 
     * POST /api/projets
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre_fr' => 'required|string|max:500',
            'titre_en' => 'nullable|string|max:500',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'objectifs_fr' => 'nullable|string',
            'objectifs_en' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'statut' => ['sometimes', Rule::in(Projet::STATUTS)],
            'financeur' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'axe_de_recherche_id' => 'nullable|exists:axes_recherche,id',
            'livrables' => 'nullable|string',
            'visible' => 'boolean',
            'chercheur_ids' => 'nullable|array',
            'chercheur_ids.*' => 'exists:chercheurs,id',
            'partenaire_ids' => 'nullable|array',
            'partenaire_ids.*' => 'exists:partenaires,id',
        ]);

        // Créer le projet
        $projet = Projet::create($validated);

        // Associer les chercheurs
        if ($request->has('chercheur_ids')) {
            $projet->chercheurs()->sync($request->chercheur_ids);
        }

        // Associer les partenaires
        if ($request->has('partenaire_ids')) {
            $projet->partenaires()->sync($request->partenaire_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Projet créé avec succès',
            'data' => $projet->fresh(['axeRecherche', 'chercheurs', 'partenaires'])
        ], 201);
    }

    /**
     * Met à jour un projet existant
     * 
     * PUT /api/projets/{id}
     */
    public function update(Request $request, $id)
    {
        $projet = Projet::findOrFail($id);

        $validated = $request->validate([
            'titre_fr' => 'sometimes|required|string|max:500',
            'titre_en' => 'nullable|string|max:500',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'objectifs_fr' => 'nullable|string',
            'objectifs_en' => 'nullable|string',
            'date_debut' => 'sometimes|required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'statut' => ['sometimes', Rule::in(Projet::STATUTS)],
            'financeur' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'axe_de_recherche_id' => 'nullable|exists:axes_recherche,id',
            'livrables' => 'nullable|string',
            'visible' => 'boolean',
            'chercheur_ids' => 'nullable|array',
            'chercheur_ids.*' => 'exists:chercheurs,id',
            'partenaire_ids' => 'nullable|array',
            'partenaire_ids.*' => 'exists:partenaires,id',
        ]);

        $projet->update($validated);

        // Mettre à jour les chercheurs
        if ($request->has('chercheur_ids')) {
            $projet->chercheurs()->sync($request->chercheur_ids);
        }

        // Mettre à jour les partenaires
        if ($request->has('partenaire_ids')) {
            $projet->partenaires()->sync($request->partenaire_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Projet mis à jour avec succès',
            'data' => $projet->fresh(['axeRecherche', 'chercheurs', 'partenaires'])
        ], 200);
    }

    /**
     * Supprime un projet
     * 
     * DELETE /api/projets/{id}
     */
    public function destroy($id)
    {
        $projet = Projet::findOrFail($id);
        $projet->delete();

        return response()->json([
            'success' => true,
            'message' => 'Projet supprimé avec succès'
        ], 200);
    }
}
