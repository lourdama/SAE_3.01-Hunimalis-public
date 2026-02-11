<?php

namespace App\Http\Controllers;

use App\Models\Professionnel;
use App\Models\ProfessionnelMfaChallenge;
use App\Services\SmsSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // =========================
        // LOGIN PROFESSIONNEL (web)
        // =========================
        $pro = Professionnel::where('emailpro', $credentials['email'])->first();

        if ($pro && Hash::check($credentials['password'], $pro->mdp)) {

            if ($pro->statut_creation === 'En attente') {
                return back()->withErrors([
                    'email' => "Votre compte est encore en attente de validation par le service clientèle. Vous recevrez un e-mail et un SMS dès qu'il sera validé.",
                ])->withInput(['email' => $credentials['email']]);
            }

            if ($pro->statut_creation === 'Refusé') {
                return back()->withErrors([
                    'email' => "Votre demande de création de compte a été refusée. Pour plus d'informations, veuillez contacter le service clientèle.",
                ])->withInput(['email' => $credentials['email']]);
            }

            if ($pro->mfa_enabled === false) {
                Auth::guard('web')->login($pro);
                $request->session()->regenerate();
                return redirect()->intended('/dashboard');
            }

            if (empty($pro->telpro) || $pro->telpro_verified_at === null) {
                Auth::guard('web')->login($pro);
                $request->session()->regenerate();

                return redirect('/pro/securite')
                    ->withErrors(['telpro' => "Veuillez renseigner et vérifier votre numéro de téléphone pour activer l’authentification multifacteur."]);
            }

            $code = (string) random_int(100000, 999999);

            ProfessionnelMfaChallenge::where('idpro', $pro->idpro)->delete();

            $challenge = ProfessionnelMfaChallenge::create([
                'idpro' => $pro->idpro,
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(5),
                'attempts' => 0,
            ]);

            $request->session()->put('mfa_pro_id', $pro->idpro);
            $request->session()->put('mfa_challenge_id', $challenge->idchallenge);

            app(SmsSender::class)->send($pro->telpro, "Hunimalis - votre code de connexion : {$code} (valable 5 min)");

            return redirect()->route('mfa.form');
        }

        // =========================
        // LOGIN EMPLOYE
        // =========================
        if (Auth::guard('employe')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            $user = Auth::guard('employe')->user();

            if ($user->poste && stripos($user->poste->nomposte, 'Secrétaire') !== false) {
                $request->session()->regenerate();
                return redirect()->intended(route('secretaire.agenda'));
            } else {
                Auth::guard('employe')->logout();
                return back()->withErrors([
                    'email' => "Accès refusé. Ce compte n'a pas les droits de secrétaire.",
                ])->withInput(['email' => $credentials['email']]);
            }
        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects.',
        ]);
    }

    public function showMfaForm(Request $request)
    {
        if (!$request->session()->has('mfa_pro_id') || !$request->session()->has('mfa_challenge_id')) {
            return redirect()->route('login');
        }

        return view('auth.mfa');
    }

    public function verifyMfa(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $proId = $request->session()->get('mfa_pro_id');
        $challengeId = $request->session()->get('mfa_challenge_id');

        if (!$proId || !$challengeId) {
            return redirect()->route('login');
        }

        $challenge = ProfessionnelMfaChallenge::where('idchallenge', $challengeId)
            ->where('idpro', $proId)
            ->first();

        if (!$challenge) {
            return back()->withErrors(['code' => 'Code invalide.']);
        }

        if (now()->greaterThan($challenge->expires_at)) {
            $challenge->delete();
            return back()->withErrors(['code' => 'Code expiré. Cliquez sur "Renvoyer un code".']);
        }

        if ($challenge->attempts >= 5) {
            $challenge->delete();
            return back()->withErrors(['code' => 'Trop de tentatives. Un nouveau code est nécessaire.']);
        }

        $challenge->attempts++;
        $challenge->save();

        if (!Hash::check($request->input('code'), $challenge->code_hash)) {
            return back()->withErrors(['code' => 'Code incorrect.']);
        }

        $pro = Professionnel::findOrFail($proId);
        Auth::guard('web')->login($pro);
        $request->session()->regenerate();

        $challenge->delete();
        $request->session()->forget(['mfa_pro_id', 'mfa_challenge_id']);

        return redirect()->intended('/dashboard');
    }

    public function resendMfa(Request $request)
    {
        $proId = $request->session()->get('mfa_pro_id');

        if (!$proId) {
            return redirect()->route('login');
        }

        $pro = Professionnel::find($proId);
        if (!$pro || empty($pro->telpro)) {
            return redirect()->route('login');
        }

        $code = (string) random_int(100000, 999999);

        ProfessionnelMfaChallenge::where('idpro', $pro->idpro)->delete();

        $challenge = ProfessionnelMfaChallenge::create([
            'idpro' => $pro->idpro,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(5),
            'attempts' => 0,
        ]);

        $request->session()->put('mfa_challenge_id', $challenge->idchallenge);

        app(SmsSender::class)->send($pro->telpro, "Hunimalis - votre nouveau code : {$code} (valable 5 min)");

        return back();
    }

    public function showClientLoginForm()
    {
        return view('auth.login', ['type' => 'client']);
    }

    public function clientLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('client')->attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->intended('/client/dashboard');
        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects (Compte Client).',
        ]);
    }

    public function logout(Request $request)
    {
        if (Auth::guard('client')->check()) {
            Auth::guard('client')->logout();
        } elseif (Auth::guard('employe')->check()) {
            Auth::guard('employe')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
