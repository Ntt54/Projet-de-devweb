<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Modèle Actualite
 * Représente une actualité du laboratoire
 */
class Actualite extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'titre_fr',
        'titre_en',
        'contenu_fr',
        'contenu_en',
        'categorie',
        'auteur_id',
        'date_publication',
        'image',
        'visible',
        'mis_en_avant',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'date_publication' => 'date',
        'visible' => 'boolean',
        'mis_en_avant' => 'boolean',
    ];

    /**
     * Catégories disponibles
     */
    const CATEGORIES = ['Prix', 'Soutenance', 'Publication Majeure', 'Annonce', 'Autre'];

    /**
     * Boot du modèle - date de publication automatique
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($actualite) {
            if (!$actualite->date_publication) {
                $actualite->date_publication = now()->toDateString();
            }
        });
    }

    /**
     * Obtenir le titre selon la langue demandée
     */
    public function getTitreAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->titre_en ? $this->titre_en : $this->titre_fr;
    }

    /**
     * Obtenir le contenu selon la langue demandée
     */
    public function getContenuAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->contenu_en ? $this->contenu_en : $this->contenu_fr;
    }

    /**
     * Obtenir l'URL de l'image
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return Storage::url('actualites/' . $this->image);
        }
        return null;
    }

    /**
     * Relation avec l'auteur (BelongsTo)
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    /**
     * Scope pour filtrer les actualités visibles
     */
    public function scopeVisibles($query)
    {
        return $query->where('visible', true);
    }

    /**
     * Scope pour filtrer par catégorie
     */
    public function scopeCategorie($query, $categorie)
    {
        return $query->where('categorie', $categorie);
    }

    /**
     * Scope pour les actualités mises en avant
     */
    public function scopeMisEnAvant($query)
    {
        return $query->where('mis_en_avant', true);
    }

    /**
     * Scope pour ordonner par date de publication décroissante
     */
    public function scopeRecentes($query)
    {
        return $query->orderByDesc('date_publication');
    }
}
