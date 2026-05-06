<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chercheur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Contrôleur API pour la gestion des chercheurs
 */
class ChercheurController extends Controller
{
    /**
     * Liste tous les chercheurs avec filtres optionnels
     * 
     * GET /api/chercheurs
     */
    public function index(Request $request)
    {
        $query = Chercheur::with(['axeRecherche', 'publications', 'projets']);

        // Filtre par grade
        if ($request->has('grade')) {
            $query->grade($request->grade);
        }

        // Filtre par axe de recherche
        if ($request->has('axe_id')) {
            $query->axe($request->axe_id);
        }

        // Filtre par statut (actif/inactif)
        if ($request->has('statut')) {
            $query->where('statut', filter_var($request->statut, FILTER_VALIDATE_BOOLEAN));
        }

        // Recherche par nom
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('prenom', 'LIKE', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $chercheurs = $query->orderBy('nom')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $chercheurs
        ], 200);
    }

    /**
     * Affiche le détail d'un chercheur
     * 
     * GET /api/chercheurs/{id}
     */
    public function show($id)
    {
        $chercheur = Chercheur::with([
            'axeRecherche.responsable',
            'publications.auteurs',
            'projets.chercheurs',
            'publications' => function($q) {
                $q->withPivot('ordre_auteur')->orderBy('pivot_ordre_auteur');
            }
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $chercheur
        ], 200);
    }

    /**
     * Crée un nouveau chercheur
     * 
     * POST /api/chercheurs
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'grade' => ['required', Rule::in(Chercheur::GRADES)],
            'email_institutionnel' => 'required|email|max:255',
            'biographie_fr' => 'nullable|string',
            'biographie_en' => 'nullable|string',
            'photo' => 'nullable|image|max:2048', // Max 2MB
            'axe_de_recherche_id' => 'nullable|exists:axes_recherche,id',
            'date_intégration' => 'nullable|date',
            'statut' => 'boolean',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Gestion de l'upload de photo
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
            $validated['photo'] = basename($photoPath);
        }

        $chercheur = Chercheur::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Chercheur créé avec succès',
            'data' => $chercheur->fresh(['axeRecherche'])
        ], 201);
    }

    /**
     * Met à jour un chercheur existant
     * 
     * PUT /api/chercheurs/{id}
     */
    public function update(Request $request, $id)
    {
        $chercheur = Chercheur::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'grade' => ['sometimes', Rule::in(Chercheur::GRADES)],
            'email_institutionnel' => 'sometimes|required|email|max:255',
            'biographie_fr' => 'nullable|string',
            'biographie_en' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'axe_de_recherche_id' => 'nullable|exists:axes_recherche,id',
            'date_intégration' => 'nullable|date',
            'statut' => 'boolean',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Gestion de l'upload de photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($chercheur->photo) {
                Storage::disk('public')->delete('photos/' . $chercheur->photo);
            }
            
            $photoPath = $request->file('photo')->store('photos', 'public');
            $validated['photo'] = basename($photoPath);
        }

        $chercheur->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Chercheur mis à jour avec succès',
            'data' => $chercheur->fresh(['axeRecherche'])
        ], 200);
    }

    /**
     * Supprime un chercheur (Admin uniquement)
     * 
     * DELETE /api/chercheurs/{id}
     */
    public function destroy($id)
    {
        $chercheur = Chercheur::findOrFail($id);

        // Supprimer la photo si elle existe
        if ($chercheur->photo) {
            Storage::disk('public')->delete('photos/' . $chercheur->photo);
        }

        $chercheur->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chercheur supprimé avec succès'
        ], 200);
    }
}
