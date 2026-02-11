<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professionnel;

class VitrineController extends Controller
{
    public function show($id)
    {
        $pro = Professionnel::with(['prestations', 'produits'])
            ->where('idpro', $id)
            ->firstOrFail();
        return view('client.professionnel.show', compact('pro'));
    }
}