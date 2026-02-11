<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Facture;
use App\Models\Acheter;
use App\Models\Professionnel;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;

class PanierController extends Controller
{
    private function fuzzyMatch($term, $text)
    {
        $term = mb_strtolower($term);
        $text = mb_strtolower($text);

        if (str_contains($text, $term))
            return true;

        $words = explode(' ', $text);
        foreach ($words as $word) {
            if (strlen($word) < 3)
                continue;
            $dist = levenshtein($term, $word);
            $tolerance = (strlen($term) > 5) ? 2 : 1;
            if ($dist <= $tolerance)
                return true;
        }
        return false;
    }

    public function shop(Request $request)
    {
        $query = Produit::with('professionnel');

        if ($request->filled('pro_id')) {
            $query->where('idpro', $request->pro_id);
        }

        $produits = $query->get();

        if ($request->filled('search')) {
            $search = $request->search;
            $produits = $produits->filter(function ($produit) use ($search) {
                return $this->fuzzyMatch($search, $produit->nomproduit);
            });
        }

        $professionnels = Professionnel::has('produits')->get();

        return view('boutique.index', compact('produits', 'professionnels'));
    }

    public function autocomplete(Request $request)
    {
        $search = $request->get('query');
        if ($search) {
            $allProducts = Produit::select('nomproduit')->distinct()->get();
            $filtered = $allProducts->filter(function ($p) use ($search) {
                return $this->fuzzyMatch($search, $p->nomproduit);
            })->take(5);
            return response()->json($filtered->values());
        }
        return response()->json([]);
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $details) {
            $total += $details['price'] * (1 + $details['tax'] / 100) * $details['quantity'];
        }
        return view('panier.index', compact('cart', 'total'));
    }

    public function addToCart($id)
    {
        $produit = Produit::with('professionnel')->findOrFail($id);
        $cart = session()->get('cart', []);

        $currentQuantity = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        $stockPrevisionnel = $produit->stock_previsionnel;

        if ($currentQuantity + 1 > $stockPrevisionnel) {
            return redirect()->back()->with('error', "Stock insuffisant ! Il ne reste que {$stockPrevisionnel} exemplaire(s) disponible(s).");
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $produit->nomproduit,
                "quantity" => 1,
                "price" => $produit->prixht,
                "tax" => $produit->taxeapplicable,
                "pro_id" => $produit->idpro,
                "groomer" => $produit->professionnel->nompro ?? 'Hunimalis',
                "description" => $produit->description
            ];
        }
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produit ajouté au panier !');
    }

    public function update(Request $request)
    {
        if ($request->id && $request->action) {
            $cart = session()->get('cart');
            $produit = Produit::find($request->id);

            $error = false;
            $message = '';

            if (isset($cart[$request->id])) {

                if ($request->action == 'plus') {
                    $stockPrevisionnel = $produit->stock_previsionnel;

                    if ($produit && $cart[$request->id]['quantity'] + 1 <= $stockPrevisionnel) {
                        $cart[$request->id]['quantity']++;
                        session()->put('cart', $cart);
                    } else {
                        $error = true;
                        $message = "Stock maximum atteint";
                    }
                } elseif ($request->action == 'minus') {
                    $cart[$request->id]['quantity']--;
                    if ($cart[$request->id]['quantity'] <= 0) {
                        unset($cart[$request->id]);
                    }
                    session()->put('cart', $cart);
                }

                if ($request->wantsJson() || $request->ajax()) {

                    $cart = session()->get('cart');

                    $itemTotal = 0;
                    $cartTotal = 0;
                    $quantity = 0;
                    $removed = !isset($cart[$request->id]);

                    if (!$removed) {
                        $details = $cart[$request->id];
                        $quantity = $details['quantity'];
                        $itemTotal = $details['price'] * (1 + $details['tax'] / 100) * $quantity;
                    }

                    if ($cart) {
                        foreach ($cart as $details) {
                            $cartTotal += $details['price'] * (1 + $details['tax'] / 100) * $details['quantity'];
                        }
                    }

                    return response()->json([
                        'success' => !$error,
                        'error' => $error,
                        'message' => $message,
                        'quantity' => $quantity,
                        'itemTotal' => number_format($itemTotal, 2) . ' €',
                        'cartTotal' => number_format($cartTotal, 2) . ' €',
                        'removed' => $removed
                    ]);
                }
            }
        }

        return redirect()->back();
    }

    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
        }
        return redirect()->back();
    }

    public function history()
    {
        $factures = Facture::where('idclient', Auth::guard('client')->id())
            ->whereNotNull('idmodereglement')
            ->orderBy('datefacture', 'desc')
            ->get();
        return view('clients.orders.index', compact('factures'));
    }

    public function showOrder($id)
    {
        $facture = Facture::with(['produits', 'client'])
            ->where('idclient', Auth::guard('client')->id())
            ->findOrFail($id);
        return view('clients.orders.show', compact('facture'));
    }

    public function checkout()
    {
        $cart = session()->get('cart');
        if (!$cart)
            return redirect()->back();

        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];
        $totalPrice = 0;
        $firstProId = null;

        foreach ($cart as $id => $details) {
            if (!$firstProId)
                $firstProId = $details['pro_id'];
            $prixTtcUnitaire = $details['price'] * (1 + ($details['tax'] / 100));
            $totalPrice += $prixTtcUnitaire * $details['quantity'];
            $prixStripe = (int) round($prixTtcUnitaire * 100);

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => ['name' => $details['name']],
                    'unit_amount' => $prixStripe,
                ],
                'quantity' => $details['quantity'],
            ];
        }

        $facture = Facture::create([
            'idclient' => Auth::guard('client')->id(),
            'datefacture' => now(),
            'idmodereglement' => 1,
            'montanttotal' => $totalPrice,
            'statutpaiement' => 'en_attente',
            'statut_livraison' => 'non_livree',
            'idpro' => $firstProId
        ]);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('client.payment.success') . '?facture_id=' . $facture->numfacture,
            'cancel_url' => route('client.cart.index'),
        ]);

        foreach ($cart as $id => $details) {
            Acheter::create([
                'numfacture' => $facture->numfacture,
                'idproduit' => $id,
                'quantiteachetee' => $details['quantity'],
                'prixht' => $details['price'],
                'taxeapplicable' => $details['tax']
            ]);

        }

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $facture_id = $request->get('facture_id');
        $facture = null;

        if ($facture_id) {
            $facture = Facture::with(['client', 'achats.produit'])->find($facture_id);
            if ($facture && $facture->statutpaiement === 'en_attente') {
                $facture->statutpaiement = 'paye';
                $facture->save();
                session()->forget('cart');
            }
        }
        return view('paiement.success', compact('facture'));
    }
}