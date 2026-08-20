<?php

namespace App\Http\Controllers\Premium;

use App\Http\Controllers\Controller;
use App\Models\PremiumBoost;
use App\Models\PlayerProfile;
use App\Services\GeniusPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PremiumController extends Controller
{
    protected $geniusPay;

    public function __construct(GeniusPayService $geniusPay)
    {
        $this->geniusPay = $geniusPay;
    }

    public function index()
    {
        $user    = Auth::user();
        $profile = $user->playerProfile;

        $isPremium    = $profile->is_premium && $profile->premium_expires_at >= now();
        $expiresAt    = $profile->premium_expires_at;
        $boostHistory = PremiumBoost::where('player_profile_id', $profile->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('premium.index', compact('profile', 'isPremium', 'expiresAt', 'boostHistory'));
    }

    public function initiate(Request $request)
    {
        $profile = Auth::user()->playerProfile;

        if ($profile->is_premium && $profile->premium_expires_at >= now()) {
            return redirect()->route('premium.index')
                ->with('info', 'Vous avez déjà un boost actif jusqu\'au ' . $profile->premium_expires_at->format('d/m/Y') . '.');
        }

        $amount = 350;

        // Ta référence interne (utile pour tes propres logs/UI)
        $boost = PremiumBoost::create([
            'player_profile_id' => $profile->id,
            'amount'            => $amount,
            'currency'          => 'XOF',
            'reference'         => 'FC-' . strtoupper(Str::random(10)),
            'status'            => 'pending',
            'duration_days'     => 7,
        ]);

        $result = $this->geniusPay->initiatePayment(
            $amount,
            ['boost_id' => $boost->id], // <- clé de réconciliation avec le webhook
            'Visibilité Premium FootballConnect - 1 semaine'
        );

        if ($result && $result['checkout_url']) {
            // On stocke LA VRAIE référence GeniusPay (MTX-...)
            $boost->update(['geniuspay_reference' => $result['reference']]);
            return redirect($result['checkout_url']);
        }

        $boost->update(['status' => 'failed']);
        return redirect()->route('premium.index')
            ->with('error', 'Impossible d\'initier le paiement pour le moment. Veuillez réessayer plus tard.');
    }

    /**
     * Point d'entrée unique : vrai webhook GeniusPay (POST signé) OU
     * simple retour navigateur (GET après success_url).
     */
    public function callback(Request $request)
    {
        if ($request->isMethod('post') && $request->hasHeader('X-Webhook-Signature')) {
            return $this->handleWebhook($request);
        }

        // Retour navigateur : on ne fait JAMAIS confiance à ça pour activer
        // le compte, on affiche juste un état "en attente de confirmation".
        // L'activation réelle se fait uniquement via handleWebhook().
        return view('premium.retour');
    }

    protected function handleWebhook(Request $request)
    {
        $signature = $request->header('X-Webhook-Signature');
        $timestamp = $request->header('X-Webhook-Timestamp');
        $payload   = $request->all();

        $expected = hash_hmac(
            'sha256',
            $timestamp . '.' . json_encode($payload),
            config('services.geniuspay.webhook_secret')
        );

        if (!hash_equals($expected, (string) $signature)) {
            Log::warning('GeniusPay webhook: signature invalide');
            return response()->json(['detail' => 'Invalid signature'], 401);
        }

        if (abs(time() - (int) $timestamp) > 300) {
            return response()->json(['detail' => 'Timestamp too old'], 400);
        }

        if (($payload['event'] ?? null) !== 'payment.success') {
            return response()->json(['status' => 'ignored']);
        }

        $reference = $payload['data']['reference'] ?? null;
        $boostId   = $payload['data']['metadata']['boost_id'] ?? null;

        $boost = $boostId
            ? PremiumBoost::find($boostId)
            : PremiumBoost::where('geniuspay_reference', $reference)->first();

        if (!$boost) {
            Log::error("GeniusPay webhook: boost introuvable (boost_id={$boostId}, reference={$reference})");
            return response()->json(['status' => 'boost not found'], 404);
        }

        if ($boost->status === 'paid') {
            return response()->json(['status' => 'already processed']); // idempotence
        }

        // Double vérification via l'API (statut + montant) avant d'activer
        if (!$this->geniusPay->verifyPayment($reference, (int) $boost->amount)) {
            Log::warning("GeniusPay webhook: vérification échouée pour {$reference}");
            return response()->json(['status' => 'verification failed'], 422);
        }

        $boost->update([
            'status'               => 'paid',
            'geniuspay_reference'  => $reference,
            'paid_at'              => now(),
        ]);

        $profile = PlayerProfile::findOrFail($boost->player_profile_id);
        $newExpiry = $profile->premium_expires_at && $profile->premium_expires_at > now()
            ? $profile->premium_expires_at->addDays(7)
            : now()->addDays(7);

        $profile->update([
            'is_premium'         => true,
            'premium_expires_at' => $newExpiry,
        ]);

        return response()->json(['status' => 'ok']);
    }

    public static function deactivateExpiredBoosts(): int
    {
        $expired = PlayerProfile::where('is_premium', true)
            ->where('premium_expires_at', '<', now())
            ->get();

        foreach ($expired as $profile) {
            $profile->update([
                'is_premium'         => false,
                'premium_expires_at' => null,
            ]);
        }

        return $expired->count();
    }
}