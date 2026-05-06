<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle NewsletterSubscription
 * Représente un abonné à la newsletter du laboratoire
 */
class NewsletterSubscription extends Model
{
    use HasFactory;

    /**
     * Le nom de la table associée au modèle.
     */
    protected $table = 'newsletter_subscriptions';

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'email',
        'unsubscribe_token',
        'is_active',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Boot du modèle - génération automatique du token
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($subscription) {
            if (!$subscription->unsubscribe_token) {
                $subscription->unsubscribe_token = \Illuminate\Support\Str::uuid()->toString();
            }
        });
    }

    /**
     * Scope pour filtrer les abonnements actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('is_active', true);
    }
}
