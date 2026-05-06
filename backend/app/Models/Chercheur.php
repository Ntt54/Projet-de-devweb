<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Modèle Chercheur
 * Représente un membre du laboratoire de recherche
 */
class Chercheur extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'grade',
        'photo',
        'biographie_fr',
        'biographie_en',
        'email_institutionnel',
        'axe_de_recherche_id',
        'date_intégration',
        'statut',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'date_intégration' => 'date',
        'statut' => 'boolean',
    ];

    /**
     * Grades disponibles
     */
    const GRADES = [
        'Professeur',
        'MCF',
        'Doctorant',
        'Ingénieur',
        'Post-doc',
    ];

    /**
     * Obtenir le nom complet du chercheur
     */
    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    /**
     * Obtenir la biographie selon la langue demandée
     */
    public function getBiographieAttribute($value = null)
    {
        $lang = request()->get('lang', 'fr');
        return $lang === 'en' && $this->biographie_en ? $this->biographie_en : $this->biographie_fr;
    }

    /**
     * Relation avec le compte utilisateur (HasOne - inverse)
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    /**
     * Relation avec l'axe de recherche (BelongsTo)
     */
    public function axeRecherche(): BelongsTo
    {
        return $this->belongsTo(AxeRecherche::class, 'axe_de_recherche_id');
    }

    /**
     * Relation avec les publications (BelongsToMany)
     */
    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'publication_chercheur')
                    ->withPivot('ordre_auteur')
                    ->withTimestamps();
    }

    /**
     * Relation avec les projets (BelongsToMany)
     */
    public function projets(): BelongsToMany
    {
        return $this->belongsToMany(Projet::class, 'projet_chercheur')
                    ->withTimestamps();
    }

    /**
     * Relation en tant que responsable d'un axe (HasMany)
     */
    public function axesResponsables(): HasMany
    {
        return $this->hasMany(AxeRecherche::class, 'responsable_id');
    }

    /**
     * Scope pour filtrer les chercheurs actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('statut', true);
    }

    /**
     * Scope pour filtrer par grade
     */
    public function scopeGrade($query, $grade)
    {
        return $query->where('grade', $grade);
    }

    /**
     * Scope pour filtrer par axe de recherche
     */
    public function scopeAxe($query, $axeId)
    {
        return $query->where('axe_de_recherche_id', $axeId);
    }
}
