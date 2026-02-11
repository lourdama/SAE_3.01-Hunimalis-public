<?php

namespace App\Http\Controllers;

use App\Models\PosteEmploye;
use Illuminate\Http\Request;

class PosteController extends Controller
{
    public function index()
    {
        $postes = PosteEmploye::allCached()->sortBy('nomposte');
        return view('postes.index', compact('postes'));
    }

    public function store(Request $request)
    {
        $request->validate(['nomposte' => 'required|string|max:100']);
        
        PosteEmploye::create(['nomposte' => $request->nomposte]);

        return redirect()->back()->with('success', 'Nouveau poste ajouté !');
    }
}