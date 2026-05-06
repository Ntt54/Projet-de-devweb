<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Modèle AxeRecherche
 * Représente un axe de recherche du laboratoire
 */
class AxeRecherche extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'titre_fr',
        'titre_en',
        'description_fr',
        'description_en',
        'icone',
        'responsable_id',
    ];

    /**
     * Obtenir le titre selon la langue demandée
     */
    public function getTitreAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->titre_en ? $this->titre_en : $this->titre_fr;
    }

    /**
     * Obtenir la description selon la langue demandée
     */
    public function getDescriptionAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->description_en ? $this->description_en : $this->description_fr;
    }

    /**
     * Relation avec le chercheur responsable (BelongsTo)
     */
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Chercheur::class, 'responsable_id');
    }

    /**
     * Relation avec les chercheurs de cet axe (HasMany)
     */
    public function chercheurs(): HasMany
    {
        return $this->hasMany(Chercheur::class, 'axe_de_recherche_id');
    }

    /**
     * Relation avec les publications (HasMany)
     */
    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class, 'axe_de_recherche_id');
    }

    /**
     * Relation avec les projets (HasMany)
     */
    public function projets(): HasMany
    {
        return $this->hasMany(Projet::class, 'axe_de_recherche_id');
    }
}
