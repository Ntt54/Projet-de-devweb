<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Modèle Projet
 * Représente un projet de recherche du laboratoire
 */
class Projet extends Model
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
        'objectifs_fr',
        'objectifs_en',
        'date_debut',
        'date_fin',
        'statut',
        'financeur',
        'budget',
        'axe_de_recherche_id',
        'livrables',
        'visible',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'budget' => 'decimal:2',
        'visible' => 'boolean',
    ];

    /**
     * Statuts disponibles
     */
    const STATUTS = ['En cours', 'Terminé', 'À venir'];

    /**
     * Boot du modèle - mise à jour automatique du statut
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($projet) {
            $projet->updateStatutAutomatique();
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
     * Obtenir la description selon la langue demandée
     */
    public function getDescriptionAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->description_en ? $this->description_en : $this->description_fr;
    }

    /**
     * Obtenir les objectifs selon la langue demandée
     */
    public function getObjectifsAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->objectifs_en ? $this->objectifs_en : $this->objectifs_fr;
    }

    /**
     * Mettre à jour automatiquement le statut selon les dates
     */
    public function updateStatutAutomatique()
    {
        $aujourdHui = now()->toDateString();

        if ($this->date_fin && $this->date_fin < $aujourdHui) {
            $this->statut = 'Terminé';
        } elseif ($this->date_debut > $aujourdHui) {
            $this->statut = 'À venir';
        } else {
            $this->statut = 'En cours';
        }
    }

    /**
     * Vérifie si le projet est en cours
     */
    public function isEnCours(): bool
    {
        $this->updateStatutAutomatique();
        return $this->statut === 'En cours';
    }

    /**
     * Relation avec l'axe de recherche (BelongsTo)
     */
    public function axeRecherche(): BelongsTo
    {
        return $this->belongsTo(AxeRecherche::class, 'axe_de_recherche_id');
    }

    /**
     * Relation avec les chercheurs impliqués (BelongsToMany)
     */
    public function chercheurs(): BelongsToMany
    {
        return $this->belongsToMany(Chercheur::class, 'projet_chercheur')
                    ->withTimestamps();
    }

    /**
     * Relation avec les partenaires (BelongsToMany)
     */
    public function partenaires(): BelongsToMany
    {
        return $this->belongsToMany(Partenaire::class, 'partenaire_projet')
                    ->withTimestamps();
    }

    /**
     * Scope pour filtrer les projets visibles
     */
    public function scopeVisibles($query)
    {
        return $query->where('visible', true);
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour filtrer par axe de recherche
     */
    public function scopeAxe($query, $axeId)
    {
        return $query->where('axe_de_recherche_id', $axeId);
    }

    /**
     * Scope pour les projets en cours
     */
    public function scopeEnCours($query)
    {
        $aujourdHui = now()->toDateString();
        return $query->where('date_debut', '<=', $aujourdHui)
                     ->where(function($q) use ($aujourdHui) {
                         $q->whereNull('date_fin')
                           ->orWhere('date_fin', '>=', $aujourdHui);
                     });
    }

    /**
     * Scope pour les projets à venir
     */
    public function scopeAVenir($query)
    {
        return $query->where('date_debut', '>', now()->toDateString());
    }

    /**
     * Scope pour les projets terminés
     */
    public function scopeTermine($query)
    {
        return $query->whereNotNull('date_fin')
                     ->where('date_fin', '<', now()->toDateString());
    }
}
