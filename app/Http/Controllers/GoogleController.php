<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Professionnel;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Database\QueryException;

class GoogleController extends Controller
{
    public function redirectPro()
    {
        session(['login_type' => 'pro']);
        return Socialite::driver('google')->redirect();
    }

    public function redirectClient()
    {
        session(['login_type' => 'client']);
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            $type = session('login_type', 'pro');

            if ($type === 'client') {
                return $this->handleClientLogin($googleUser);
            } else {
                return $this->handleProLogin($googleUser);
            }

        } catch (QueryException $e) {
            $route = (session('login_type') === 'client') ? 'client.login' : 'login';
            return redirect()->route($route)->with('error', 'Erreur technique : La base de données n\'est pas à jour (colonne google_id manquante).');
        } catch (\Exception $e) {
            $route = (session('login_type') === 'client') ? 'client.login' : 'login';
            return redirect()->route($route)->with('error', 'Connexion annulée ou échouée.');
        }
    }

    protected function handleProLogin($googleUser)
    {
        $pro = Professionnel::where('google_id', $googleUser->id)
                            ->orWhere('emailpro', $googleUser->email)
                            ->first();

        if ($pro) {
            if (!$pro->google_id) {
                $pro->update(['google_id' => $googleUser->id]);
            }
            Auth::guard('web')->login($pro);
            return redirect()->route('dashboard');
        } 
        
        return redirect()->route('login')->with('error', 'Aucun compte professionnel trouvé pour cet email. Veuillez vous inscrire manuellement.');
    }

    protected function handleClientLogin($googleUser)
    {
        $client = Client::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email) 
                        ->first();

        if ($client) {
            if (!$client->google_id) {
                $client->update(['google_id' => $googleUser->id]);
            }
            Auth::guard('client')->login($client);
            return redirect()->route('client.dashboard');
        }

        return redirect()->route('client.login')->with('error', 'Aucun compte client trouvé pour cet email. Veuillez créer un compte.');
    }
}