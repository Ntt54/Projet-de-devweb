<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login',
    ];

    /**
     * Les attributs qui doivent être cachés pour la sérialisation.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login' => 'datetime',
    ];

    /**
     * Rôles disponibles
     */
    const ROLE_ADMIN = 'ADMIN';
    const ROLE_EDITEUR = 'EDITEUR';
    const ROLE_CHERCHEUR = 'CHERCHEUR';
    const ROLE_LECTEUR = 'LECTEUR';

    /**
     * Vérifie si l'utilisateur est admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Vérifie si l'utilisateur est éditeur
     */
    public function isEditeur(): bool
    {
        return $this->role === self::ROLE_EDITEUR || $this->isAdmin();
    }

    /**
     * Relation avec le profil chercheur (OneToOne)
     */
    public function profilChercheur()
    {
        return $this->hasOne(Chercheur::class);
    }

    /**
     * Relation avec les actualités créées
     */
    public function actualites()
    {
        return $this->hasMany(Actualite::class, 'auteur_id');
    }
}
