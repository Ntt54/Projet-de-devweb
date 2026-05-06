<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chercheur;
use App\Models\Publication;
use App\Models\Projet;
use App\Models\Evenement;
use App\Models\Actualite;
use Illuminate\Http\Request;

/**
 * Contrôleur API pour la recherche globale
 * Permet de rechercher dans tous les contenus du site
 */
class SearchController extends Controller
{
    /**
     * Recherche full-text globale
     * 
     * GET /api/search
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');

        // Validation du terme de recherche
        if (!$query || strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Terme de recherche trop court (minimum 2 caractères)'
            ], 400);
        }

        $results = [
            'publications' => [],
            'chercheurs' => [],
            'projets' => [],
            'evenements' => [],
            'actualites' => [],
        ];

        // Recherche dans les publications
        if ($type === 'all' || $type === 'publication') {
            $results['publications'] = Publication::with(['auteurs', 'axeRecherche'])
                ->recherche($query)
                ->visibles()
                ->limit(10)
                ->get()
                ->map(function($item) use ($query) {
                    return [
                        'id' => $item->id,
                        'titre' => $item->titre,
                        'resume' => $this->highlightMatch($item->resume, $query),
                        'type' => 'publication',
                        'url' => '/publications/' . $item->id,
                        'score' => $this->calculateScore($item, $query, ['titre', 'resume']),
                    ];
                });
        }

        // Recherche dans les chercheurs
        if ($type === 'all' || $type === 'chercheur') {
            $results['chercheurs'] = Chercheur::actifs()
                ->where(function($q) use ($query) {
                    $q->where('nom', 'LIKE', "%{$query}%")
                      ->orWhere('prenom', 'LIKE', "%{$query}%");
                })
                ->with(['axeRecherche'])
                ->limit(10)
                ->get()
                ->map(function($item) use ($query) {
                    return [
                        'id' => $item->id,
                        'nom' => $item->nom_complet,
                        'grade' => $item->grade,
                        'type' => 'chercheur',
                        'url' => '/chercheurs/' . $item->id,
                        'score' => $this->calculateScore($item, $query, ['nom', 'prenom']),
                    ];
                });
        }

        // Recherche dans les projets
        if ($type === 'all' || $type === 'projet') {
            $results['projets'] = Projet::visibles()
                ->where(function($q) use ($query) {
                    $q->where('titre_fr', 'LIKE', "%{$query}%")
                      ->orWhere('description_fr', 'LIKE', "%{$query}%");
                })
                ->with(['axeRecherche'])
                ->limit(10)
                ->get()
                ->map(function($item) use ($query) {
                    return [
                        'id' => $item->id,
                        'titre' => $item->titre,
                        'description' => $this->highlightMatch($item->description, $query, 150),
                        'type' => 'projet',
                        'url' => '/projets/' . $item->id,
                        'score' => $this->calculateScore($item, $query, ['titre_fr', 'description_fr']),
                    ];
                });
        }

        // Recherche dans les événements
        if ($type === 'all' || $type === 'evenement') {
            $results['evenements'] = Evenement::nonArchives()
                ->where(function($q) use ($query) {
                    $q->where('titre_fr', 'LIKE', "%{$query}%")
                      ->orWhere('programme_fr', 'LIKE', "%{$query}%");
                })
                ->with(['intervenantsChercheurs'])
                ->limit(10)
                ->get()
                ->map(function($item) use ($query) {
                    return [
                        'id' => $item->id,
                        'titre' => $item->titre,
                        'date_debut' => $item->date_debut,
                        'type' => 'evenement',
                        'url' => '/evenements/' . $item->id,
                        'score' => $this->calculateScore($item, $query, ['titre_fr', 'programme_fr']),
                    ];
                });
        }

        // Recherche dans les actualités
        if ($type === 'all' || $type === 'actualite') {
            $results['actualites'] = Actualite::visibles()
                ->where(function($q) use ($query) {
                    $q->where('titre_fr', 'LIKE', "%{$query}%")
                      ->orWhere('contenu_fr', 'LIKE', "%{$query}%");
                })
                ->with(['auteur'])
                ->limit(10)
                ->get()
                ->map(function($item) use ($query) {
                    return [
                        'id' => $item->id,
                        'titre' => $item->titre,
                        'contenu' => $this->highlightMatch($item->contenu, $query, 150),
                        'categorie' => $item->categorie,
                        'type' => 'actualite',
                        'url' => '/actualites/' . $item->id,
                        'score' => $this->calculateScore($item, $query, ['titre_fr', 'contenu_fr']),
                    ];
                });
        }

        // Trier chaque catégorie par score de pertinence
        foreach ($results as $category => $items) {
            $results[$category] = collect($items)
                ->sortByDesc('score')
                ->values()
                ->toArray();
        }

        // Calculer le total des résultats
        $totalResults = array_sum(array_map('count', $results));

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'type' => $type,
                'total_results' => $totalResults,
                'results' => $results
            ]
        ], 200);
    }

    /**
     * Met en évidence le terme recherché dans le texte
     */
    private function highlightMatch(?string $text, string $query, int $maxLength = 100): ?string
    {
        if (!$text) {
            return null;
        }

        // Tronquer si nécessaire
        if (strlen($text) > $maxLength) {
            $text = substr($text, 0, $maxLength) . '...';
        }

        // Mettre en évidence le terme (balise HTML à styliser côté front)
        $highlighted = preg_replace(
            '/(' . preg_quote($query, '/') . ')/i',
            '<mark>$1</mark>',
            $text
        );

        return $highlighted;
    }

    /**
     * Calcule un score de pertinence simple
     */
    private function calculateScore($item, string $query, array $fields): float
    {
        $score = 0.0;
        $queryLower = strtolower($query);

        foreach ($fields as $field) {
            $value = $item->$field ?? '';
            $valueLower = strtolower($value);

            // Correspondance exacte = score plus élevé
            if (strpos($valueLower, $queryLower) === 0) {
                $score += 3.0;
            } elseif (strpos($valueLower, $queryLower) !== false) {
                $score += 1.0;
            }
        }

        return $score;
    }
}
