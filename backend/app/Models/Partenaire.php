<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

/**
 * Modèle Partenaire
 * Représente un partenaire du laboratoire
 */
class Partenaire extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'nom',
        'logo',
        'pays',
        'site_web',
        'type',
        'description_fr',
        'description_en',
    ];

    /**
     * Types de partenaires disponibles
     */
    const TYPES = ['National', 'International'];

    /**
     * Obtenir la description selon la langue demandée
     */
    public function getDescriptionAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->description_en ? $this->description_en : $this->description_fr;
    }

    /**
     * Obtenir l'URL du logo
     */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo) {
            return Storage::url('partenaires/' . $this->logo);
        }
        return null;
    }

    /**
     * Relation avec les projets associés (BelongsToMany)
     */
    public function projets(): BelongsToMany
    {
        return $this->belongsToMany(Projet::class, 'partenaire_projet')
                    ->withTimestamps();
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour filtrer par pays
     */
    public function scopePays($query, $pays)
    {
        return $query->where('pays', $pays);
    }
}
