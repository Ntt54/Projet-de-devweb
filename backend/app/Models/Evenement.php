<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

/**
 * Modèle Evenement
 * Représente un événement scientifique du laboratoire
 */
class Evenement extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'titre_fr',
        'titre_en',
        'type',
        'date_debut',
        'date_fin',
        'lieu',
        'programme_fr',
        'programme_en',
        'intervenants_externes',
        'inscription_requise',
        'lien_inscription',
        'image',
        'archive',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'intervenants_externes' => 'array',
        'inscription_requise' => 'boolean',
        'archive' => 'boolean',
    ];

    /**
     * Types d'événements disponibles
     */
    const TYPES = ['Séminaire', 'Atelier', 'Conférence', 'Soutenance'];

    /**
     * Boot du modèle - archivage automatique si date_fin dépassée
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($evenement) {
            if ($evenement->date_fin && $evenement->date_fin->isPast()) {
                $evenement->archive = true;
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
     * Obtenir le programme selon la langue demandée
     */
    public function getProgrammeAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->programme_en ? $this->programme_en : $this->programme_fr;
    }

    /**
     * Obtenir l'URL de l'image
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return Storage::url('evenements/' . $this->image);
        }
        return null;
    }

    /**
     * Vérifie si l'événement est à venir
     */
    public function isAVenir(): bool
    {
        return $this->date_debut->isFuture();
    }

    /**
     * Vérifie si l'événement est en cours
     */
    public function isEnCours(): bool
    {
        if (!$this->date_fin) {
            return $this->date_debut->isPast();
        }
        return $this->date_debut->isPast() && $this->date_fin->isFuture();
    }

    /**
     * Vérifie si l'événement est archivé
     */
    public function isArchive(): bool
    {
        return $this->archive || ($this->date_fin && $this->date_fin->isPast());
    }

    /**
     * Relation avec les chercheurs intervenants (BelongsToMany)
     */
    public function intervenantsChercheurs(): BelongsToMany
    {
        return $this->belongsToMany(Chercheur::class, 'evenement_chercheur')
                    ->withTimestamps();
    }

    /**
     * Scope pour les événements à venir
     */
    public function scopeAVenir($query)
    {
        return $query->where('date_debut', '>', now())
                     ->where('archive', false);
    }

    /**
     * Scope pour les événements archivés
     */
    public function scopeArchives($query)
    {
        return $query->where('archive', true);
    }

    /**
     * Scope pour les événements non archivés
     */
    public function scopeNonArchives($query)
    {
        return $query->where('archive', false);
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }
}
