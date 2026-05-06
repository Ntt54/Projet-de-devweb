<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Contrôleur API pour la gestion des publications scientifiques
 */
class PublicationController extends Controller
{
    /**
     * Liste toutes les publications avec filtres optionnels
     * 
     * GET /api/publications
     */
    public function index(Request $request)
    {
        $query = Publication::with(['auteurs', 'axeRecherche']);

        // Filtre par type
        if ($request->has('type')) {
            $query->type($request->type);
        }

        // Filtre par année
        if ($request->has('annee')) {
            $query->annee($request->annee);
        }

        // Filtre par axe de recherche
        if ($request->has('axe_id')) {
            $query->axe($request->axe_id);
        }

        // Filtre par auteur (chercheur_id)
        if ($request->has('auteur_id')) {
            $query->whereHas('auteurs', function($q) use ($request) {
                $q->where('chercheurs.id', $request->auteur_id);
            });
        }

        // Filtre visibilité (par défaut, seulement les visibles pour le public)
        if (!$request->user() || !$request->user()->isEditeur()) {
            $query->visibles();
        } elseif ($request->has('visible')) {
            $query->where('visible', filter_var($request->visible, FILTER_VALIDATE_BOOLEAN));
        }

        // Recherche full-text
        if ($request->has('search')) {
            $query->recherche($request->search);
        }

        // Tri
        $sortBy = $request->get('sort', 'annee');
        $order = $request->get('order', 'desc');
        $query->orderBy($sortBy, $order);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $publications = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $publications
        ], 200);
    }

    /**
     * Affiche le détail d'une publication
     * 
     * GET /api/publications/{id}
     */
    public function show($id)
    {
        $publication = Publication::with([
            'auteurs.axeRecherche',
            'axeRecherche.responsable'
        ])->findOrFail($id);

        // Vérifier la visibilité pour les non-authentifiés
        if (!$publication->visible && !auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Publication non accessible'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $publication
        ], 200);
    }

    /**
     * Crée une nouvelle publication
     * 
     * POST /api/publications
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre_fr' => 'required|string|max:500',
            'titre_en' => 'nullable|string|max:500',
            'resume_fr' => 'nullable|string',
            'resume_en' => 'nullable|string',
            'annee' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'type' => ['required', Rule::in(Publication::TYPES)],
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:10240', // Max 10MB
            'lien_doi' => 'nullable|url|max:500',
            'axe_de_recherche_id' => 'nullable|exists:axes_recherche,id',
            'mots_cles' => 'nullable|array',
            'mots_cles.*' => 'string|max:100',
            'langue' => ['required', Rule::in(Publication::LANGUES)],
            'visible' => 'boolean',
            'auteur_ids' => 'nullable|array',
            'auteur_ids.*' => 'exists:chercheurs,id',
        ]);

        // Gestion de l'upload du PDF
        if ($request->hasFile('fichier_pdf')) {
            $pdfPath = $request->file('fichier_pdf')->store('publications', 'public');
            $validated['fichier_pdf'] = basename($pdfPath);
        }

        // Créer la publication
        $publication = Publication::create($validated);

        // Associer les auteurs
        if ($request->has('auteur_ids')) {
            $publication->auteurs()->sync($request->auteur_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Publication créée avec succès',
            'data' => $publication->fresh(['auteurs', 'axeRecherche'])
        ], 201);
    }

    /**
     * Met à jour une publication existante
     * 
     * PUT /api/publications/{id}
     */
    public function update(Request $request, $id)
    {
        $publication = Publication::findOrFail($id);

        $validated = $request->validate([
            'titre_fr' => 'sometimes|required|string|max:500',
            'titre_en' => 'nullable|string|max:500',
            'resume_fr' => 'nullable|string',
            'resume_en' => 'nullable|string',
            'annee' => 'sometimes|required|integer|min:1900|max:' . (date('Y') + 1),
            'type' => ['sometimes', Rule::in(Publication::TYPES)],
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'lien_doi' => 'nullable|url|max:500',
            'axe_de_recherche_id' => 'nullable|exists:axes_recherche,id',
            'mots_cles' => 'nullable|array',
            'mots_cles.*' => 'string|max:100',
            'langue' => ['sometimes', Rule::in(Publication::LANGUES)],
            'visible' => 'boolean',
            'auteur_ids' => 'nullable|array',
            'auteur_ids.*' => 'exists:chercheurs,id',
        ]);

        // Gestion de l'upload du PDF
        if ($request->hasFile('fichier_pdf')) {
            // Supprimer l'ancien PDF si il existe
            if ($publication->fichier_pdf) {
                Storage::disk('public')->delete('publications/' . $publication->fichier_pdf);
            }
            
            $pdfPath = $request->file('fichier_pdf')->store('publications', 'public');
            $validated['fichier_pdf'] = basename($pdfPath);
        }

        $publication->update($validated);

        // Mettre à jour les auteurs
        if ($request->has('auteur_ids')) {
            $publication->auteurs()->sync($request->auteur_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Publication mise à jour avec succès',
            'data' => $publication->fresh(['auteurs', 'axeRecherche'])
        ], 200);
    }

    /**
     * Supprime une publication
     * 
     * DELETE /api/publications/{id}
     */
    public function destroy($id)
    {
        $publication = Publication::findOrFail($id);

        // Supprimer le PDF si il existe
        if ($publication->fichier_pdf) {
            Storage::disk('public')->delete('publications/' . $publication->fichier_pdf);
        }

        $publication->delete();

        return response()->json([
            'success' => true,
            'message' => 'Publication supprimée avec succès'
        ], 200);
    }

    /**
     * Recherche full-text dans les publications
     * 
     * GET /api/publications/search
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Terme de recherche trop court (minimum 2 caractères)'
            ], 400);
        }

        $publications = Publication::with(['auteurs', 'axeRecherche'])
            ->recherche($query)
            ->visibles()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $publications
        ], 200);
    }

    /**
     * Téléchargement sécurisé du PDF
     * 
     * GET /api/publications/{id}/download
     */
    public function download($id)
    {
        $publication = Publication::findOrFail($id);

        if (!$publication->hasLocalPdf()) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun fichier PDF disponible'
            ], 404);
        }

        $filePath = storage_path('app/public/publications/' . $publication->fichier_pdf);
        
        if (!file_exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);
        }

        return response()->download($filePath, $publication->titre_fr . '.pdf');
    }
}
