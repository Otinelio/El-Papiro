<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Panier;
use App\Models\Favori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailResetCode;
use App\Rules\NumeroTelephoneTogolais;
use Twilio\Rest\Client as TwilioClient;

class ClientAuthController extends Controller
{
    // Affiche le formulaire d'inscription client
    public function showRegister()
    {
        return view('client.register');
    }

    // Traite l'inscription
    public function register(Request $request)
    {
        // Validation commune
        $request->validate([
            'name' => 'required|string|max:255',
            'phoneOrEmail' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $identifier = trim($request->input('phoneOrEmail'));

        $email = null;
        $phone = null;

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            // Cas email
            $request->validate([
                'phoneOrEmail' => 'email|unique:users,email',
            ]);
            $email = $identifier;
        } else {
            // Cas téléphone
            $request->validate([
                'phoneOrEmail' => ['string', new NumeroTelephoneTogolais, 'unique:users,phone'],
            ]);
            $phone = $identifier;

            // Générer un email de substitution unique pour respecter la contrainte BD (email unique et non nul)
            $baseEmail = preg_replace('/[^0-9]/', '', $phone) ?: 'client';
            $email = $baseEmail . '@client.local';
            $suffix = 1;
            while (User::where('email', $email)->exists()) {
                $email = $baseEmail . "+{$suffix}@client.local";
                $suffix++;
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $email,
            'phone' => $phone,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // Connecter automatiquement l'utilisateur
        Auth::login($user);

        // Transférer le panier de la session vers l'utilisateur
        if (session()->has('session_id')) {
            $sessionId = session('session_id');
            Panier::where('session_id', $sessionId)->update(['user_id' => $user->id, 'session_id' => null]);

            // Transférer les favoris de la session vers l'utilisateur
            $sessionFavoris = Favori::where('session_id', $sessionId)->get();
            foreach ($sessionFavoris as $fav) {
                Favori::firstOrCreate([
                    'user_id' => $user->id,
                    'produit_id' => $fav->produit_id,
                ], [
                    'session_id' => null,
                ]);
            }
            // Supprimer les favoris de la session
            Favori::where('session_id', $sessionId)->delete();
        }

        return redirect()->route('user.index')->with('success', 'Inscription réussie !');
    }

    // Affiche le formulaire de connexion client
    public function showLogin()
    {
        return view('client.login');
    }

    // Traite la connexion
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = trim($request->input('identifier'));
        $remember = (bool) $request->boolean('remember');

        $credentials = [
            'password' => $request->password,
            'role' => 'user',
        ];

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $credentials['email'] = $identifier;
        } else {
            $credentials['phone'] = $identifier;
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Transfert panier de session vers user
            if (session()->has('session_id')) {
                $sessionId = session('session_id');
                Panier::where('session_id', $sessionId)->update(['user_id' => Auth::id(), 'session_id' => null]);

                // Transférer les favoris de la session vers l'utilisateur
                $sessionFavoris = Favori::where('session_id', $sessionId)->get();
                foreach ($sessionFavoris as $fav) {
                    Favori::firstOrCreate([
                        'user_id' => Auth::id(),
                        'produit_id' => $fav->produit_id,
                    ], [
                        'session_id' => null,
                    ]);
                }
                Favori::where('session_id', $sessionId)->delete();
            }

            return redirect()->route('user.index')->with('success', 'Connexion réussie !');
        }

        return back()->withErrors(['identifier' => 'Identifiants incorrects'])->withInput();
    }

    // Mise à jour du profil (informations personnelles)
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => ['nullable', new NumeroTelephoneTogolais, 'unique:users,phone,' . $user->id],
            'current_password' => 'required_with:password|string',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (array_key_exists('phone', $validated)) {
            $user->phone = $validated['phone'];
        }
        if (!empty($validated['password'] ?? null)) {
            // Vérifier le mot de passe actuel avant changement
            if (!Hash::check($request->input('current_password'), $user->password)) {
                return redirect()->to(url()->previous() . '#profile-modal')
                    ->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])
                    ->withInput();
            }
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        // Revenir avec le modal ouvert via fragment
        return redirect()->to(url()->previous() . '#profile-modal')
            ->with('success', 'Profil mis à jour avec succès.');
    }

    // Envoi du code de réinitialisation par email (Laravel Mail)
    public function sendResetCode(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $email = strtolower($data['email']);
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $ttlMinutes = 10;

        Cache::put("pwd_reset:{$email}", $code, now()->addMinutes($ttlMinutes));

        Mail::to($email)->send(new EmailResetCode($code, $ttlMinutes));

        return redirect()->to(url()->previous() . '#profile-modal')
            ->with('success', 'Un code de réinitialisation vous a été envoyé par email.');
    }

    // Validation du code et réinitialisation du mot de passe
    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $email = strtolower($data['email']);
        $cachedCode = Cache::get("pwd_reset:{$email}");

        if (!$cachedCode || $cachedCode !== $data['code']) {
            return redirect()->to(url()->previous() . '#profile-modal')
                ->withErrors(['code' => 'Code invalide ou expiré.'])
                ->withInput();
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            // Pour sécurité, même message
            return redirect()->to(url()->previous() . '#profile-modal')
                ->with('success', 'Mot de passe réinitialisé.');
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        Cache::forget("pwd_reset:{$email}");

        return redirect()->to(url()->previous() . '#profile-modal')
            ->with('success', 'Votre mot de passe a été réinitialisé avec succès.');
    }

    // Envoi du code de réinitialisation via téléphone (Twilio Messages API)
    public function sendResetCodePhone(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', new NumeroTelephoneTogolais],
            'channel' => 'required|in:sms,whatsapp',
        ]);

        $to = $this->formatTgToE164($data['phone']);

        // Génère et stocke le code comme pour l'email
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $ttlMinutes = 10;
        Cache::put("pwd_reset_phone:" . $to, $code, now()->addMinutes($ttlMinutes));

        // Envoi via Twilio Programmable Messaging
        $sid = config('services.twilio.sid', env('TWILIO_ACCOUNT_SID'));
        $token = config('services.twilio.token', env('TWILIO_AUTH_TOKEN'));
        $smsFrom = config('services.twilio.sms_from', env('TWILIO_SMS_FROM'));
        $waFrom = config('services.twilio.wa_from', env('TWILIO_WHATSAPP_FROM'));

        if ($data['channel'] === 'sms' && empty($smsFrom)) {
            return redirect()->to(url()->previous() . '#forgot-password-modal')
                ->withErrors(['twilio' => "Configuration Twilio: TWILIO_SMS_FROM manquant."]);
        }
        if ($data['channel'] === 'whatsapp' && empty($waFrom)) {
            return redirect()->to(url()->previous() . '#forgot-password-modal')
                ->withErrors(['twilio' => "Configuration Twilio: TWILIO_WHATSAPP_FROM manquant (format WhatsApp)."]);
        }

        $body = "Votre code de réinitialisation El Papiro est: $code (expire dans $ttlMinutes min). Ne le partagez pas.";

        try {
            $client = new TwilioClient($sid, $token);
            if ($data['channel'] === 'sms') {
                $client->messages->create($to, [
                    'from' => $smsFrom,
                    'body' => $body,
                ]);
            } else {
                $client->messages->create('whatsapp:' . $to, [
                    'from' => $waFrom,
                    'body' => $body,
                ]);
            }
        } catch (\Throwable $e) {
            return redirect()->to(url()->previous() . '#forgot-password-modal')
                ->withErrors(['twilio' => 'Erreur Twilio: ' . $e->getMessage()])
                ->withInput();
        }

        return redirect()->to(url()->previous() . '#forgot-password-modal')
            ->with('success', 'Un code de vérification a été envoyé par ' . strtoupper($data['channel']) . '.');
    }

    // Vérifie le code reçu par SMS/WhatsApp et réinitialise le mot de passe
    public function resetPasswordPhone(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', new NumeroTelephoneTogolais],
            'code' => 'required|string|size:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $to = $this->formatTgToE164($data['phone']);

        // Vérifie le code depuis le Cache
        $cached = Cache::get('pwd_reset_phone:' . $to);
        if (!$cached || $cached !== $data['code']) {
            return redirect()->to(url()->previous() . '#forgot-password-modal')
                ->withErrors(['code' => 'Code invalide ou expiré.'])
                ->withInput();
        }

        $user = User::where('phone', $data['phone'])->first();
        if (!$user) {
            return redirect()->to(url()->previous() . '#forgot-password-modal')
                ->with('success', 'Mot de passe réinitialisé.');
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        Cache::forget('pwd_reset_phone:' . $to);

        return redirect()->to(url()->previous() . '#forgot-password-modal')
            ->with('success', 'Votre mot de passe a été réinitialisé avec succès.');
    }

    // Normalise un numéro togolais en E.164 (+228...)
    private function formatTgToE164(string $raw): string
    {
        $numero = str_replace([' ', '-'], '', $raw);
        $numero = ltrim($numero, '+');
        if (!str_starts_with($numero, '228')) {
            $numero = '228' . $numero;
        }
        return '+' . $numero;
    }

    // Déconnexion client
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.index')->with('success', 'Déconnexion réussie !');
    }
}
