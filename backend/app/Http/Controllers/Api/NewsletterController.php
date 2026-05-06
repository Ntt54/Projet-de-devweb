<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Contrôleur API pour la gestion de la newsletter
 */
class NewsletterController extends Controller
{
    /**
     * S'abonner à la newsletter
     * 
     * POST /api/newsletter/subscribe
     */
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        // Vérifier si l'email est déjà abonné
        $existing = NewsletterSubscription::where('email', $validated['email'])->first();

        if ($existing) {
            if ($existing->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet email est déjà abonné à la newsletter'
                ], 400);
            } else {
                // Réactiver l'abonnement
                $existing->is_active = true;
                $existing->save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Votre abonnement à la newsletter a été réactivé'
                ], 200);
            }
        }

        // Créer un nouvel abonnement
        $subscription = NewsletterSubscription::create([
            'email' => $validated['email'],
            'unsubscribe_token' => Str::uuid()->toString(),
            'is_active' => true,
        ]);

        // TODO: Envoyer un email de confirmation (optionnel)
        // Mail::to($validated['email'])->send(new ConfirmationEmail($subscription));

        return response()->json([
            'success' => true,
            'message' => 'Vous êtes maintenant abonné à la newsletter du laboratoire'
        ], 201);
    }

    /**
     * Se désabonner de la newsletter via token
     * 
     * GET /api/newsletter/unsubscribe/{token}
     */
    public function unsubscribe($token)
    {
        $subscription = NewsletterSubscription::where('unsubscribe_token', $token)->first();

        if (!$subscription) {
            return response()->json([
                'success' => false,
                'message' => 'Token de désabonnement invalide'
            ], 404);
        }

        if (!$subscription->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'êtes plus abonné à la newsletter'
            ], 400);
        }

        $subscription->is_active = false;
        $subscription->save();

        return response()->json([
            'success' => true,
            'message' => 'Vous avez été désabonné de la newsletter avec succès'
        ], 200);
    }

    /**
     * Lister tous les abonnés (Admin uniquement)
     * 
     * GET /api/newsletter/subscribers
     */
    public function subscribers(Request $request)
    {
        $query = NewsletterSubscription::query();

        // Filtre par statut
        if ($request->has('active')) {
            $query->where('is_active', filter_var($request->active, FILTER_VALIDATE_BOOLEAN));
        }

        // Pagination
        $perPage = $request->get('per_page', 50);
        $subscribers = $query->orderByDesc('created_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $subscribers
        ], 200);
    }

    /**
     * Exporter les emails des abonnés (pour envoi externe)
     * 
     * GET /api/newsletter/export
     */
    public function export()
    {
        $emails = NewsletterSubscription::actifs()
            ->pluck('email')
            ->toArray();

        return response()->json([
            'success' => true,
            'data' => [
                'count' => count($emails),
                'emails' => $emails
            ]
        ], 200);
    }
}
