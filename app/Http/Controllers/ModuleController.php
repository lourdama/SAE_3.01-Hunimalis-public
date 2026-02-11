<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class ModuleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $myModules = $user->modules; 
        $availableModules = Module::whereNotIn('idmodule', $myModules->pluck('idmodule'))->get();

        $currentTotalHT = $myModules->sum('prixht');
        $currentTotalTTC = $myModules->reduce(function ($carry, $module) {
            return $carry + ($module->prixht * (1 + $module->taxeapplicable / 100));
        }, 0);

        return view('modules.index', compact('availableModules', 'myModules', 'currentTotalHT', 'currentTotalTTC'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'modules' => 'required|array',
            'modules.*' => 'exists:modules,idmodule'
        ]);

        $modules = Module::whereIn('idmodule', $request->modules)->get();

        $lineItems = [];
        foreach ($modules as $module) {
            $priceInCents = (int) ($module->prixht * 100); 
            
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $module->libellemodule,
                    ],
                    'unit_amount' => $priceInCents,
                ],
                'quantity' => 1,
            ];
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment', 
            
            'success_url' => route('modules.success') . '?session_id={CHECKOUT_SESSION_ID}',
            
            'cancel_url' => route('modules.index'),
            
            'metadata' => [
                'module_ids' => json_encode($request->modules),
                'user_id' => Auth::id()
            ],
        ]);

        return redirect($checkout_session->url);
    }

    public function success(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $sessionId = $request->get('session_id');

        try {
            $session = Session::retrieve($sessionId);

            if (!$session) {
                throw new \Exception('Session invalide.');
            }

            $moduleIds = json_decode($session->metadata->module_ids);
            $user = Auth::user();

            $user->modules()->syncWithoutDetaching($moduleIds);

            return redirect()->route('modules.index')->with('success', 'Paiement validé ! Vos modules sont actifs.');

        } catch (\Exception $e) {
            return redirect()->route('modules.index')->withErrors(['error' => 'Erreur lors du paiement : ' . $e->getMessage()]);
        }
    }

    public function unsubscribe($idmodule)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $user->modules()->detach($idmodule);

        return redirect()->route('modules.index')->with('success', 'Module résilié avec succès.');
    }
}