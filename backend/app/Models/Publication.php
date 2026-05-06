<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

/**
 * Modèle Publication
 * Représente une publication scientifique du laboratoire
 */
class Publication extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'titre_fr',
        'titre_en',
        'resume_fr',
        'resume_en',
        'annee',
        'type',
        'fichier_pdf',
        'lien_doi',
        'axe_de_recherche_id',
        'mots_cles',
        'langue',
        'visible',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'annee' => 'integer',
        'mots_cles' => 'array',
        'visible' => 'boolean',
    ];

    /**
     * Types de publications disponibles
     */
    const TYPES = [
        'Article',
        'Thèse',
        'Conférence',
        'Rapport',
    ];

    /**
     * Langues disponibles
     */
    const LANGUES = ['FR', 'EN'];

    /**
     * Obtenir le titre selon la langue demandée
     */
    public function getTitreAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->titre_en ? $this->titre_en : $this->titre_fr;
    }

    /**
     * Obtenir le résumé selon la langue demandée
     */
    public function getResumeAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->resume_en ? $this->resume_en : $this->resume_fr;
    }

    /**
     * Obtenir l'URL de téléchargement du PDF
     */
    public function getPdfUrlAttribute(): ?string
    {
        if ($this->lien_doi) {
            return $this->lien_doi;
        }
        
        if ($this->fichier_pdf) {
            return Storage::url('publications/' . $this->fichier_pdf);
        }
        
        return null;
    }

    /**
     * Vérifie si la publication a un fichier PDF local
     */
    public function hasLocalPdf(): bool
    {
        return $this->fichier_pdf !== null && Storage::exists('publications/' . $this->fichier_pdf);
    }

    /**
     * Relation avec l'axe de recherche (BelongsTo)
     */
    public function axeRecherche(): BelongsTo
    {
        return $this->belongsTo(AxeRecherche::class, 'axe_de_recherche_id');
    }

    /**
     * Relation avec les auteurs (BelongsToMany)
     */
    public function auteurs(): BelongsToMany
    {
        return $this->belongsToMany(Chercheur::class, 'publication_chercheur')
                    ->withPivot('ordre_auteur')
                    ->orderBy('pivot_ordre_auteur')
                    ->withTimestamps();
    }

    /**
     * Scope pour filtrer les publications visibles
     */
    public function scopeVisibles($query)
    {
        return $query->where('visible', true);
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour filtrer par année
     */
    public function scopeAnnee($query, $annee)
    {
        return $query->where('annee', $annee);
    }

    /**
     * Scope pour filtrer par axe de recherche
     */
    public function scopeAxe($query, $axeId)
    {
        return $query->where('axe_de_recherche_id', $axeId);
    }

    /**
     * Scope pour recherche full-text
     */
    public function scopeRecherche($query, $searchTerm)
    {
        return $query->where(function($q) use ($searchTerm) {
            $q->where('titre_fr', 'LIKE', "%{$searchTerm}%")
              ->orWhere('titre_en', 'LIKE', "%{$searchTerm}%")
              ->orWhere('resume_fr', 'LIKE', "%{$searchTerm}%")
              ->orWhere('resume_en', 'LIKE', "%{$searchTerm}%");
        });
    }
}
