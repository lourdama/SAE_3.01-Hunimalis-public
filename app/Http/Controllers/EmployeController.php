<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Personne;
use App\Models\PosteEmploye;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;

class EmployeController extends Controller
{
    public function index()
    {
        $employes = Employe::where('idpro', Auth::id())->with('poste', 'personne')->get();
        return view('employes.index', compact('employes'));
    }

    public function create()
    {
        $postes = PosteEmploye::allCached();
        return view('employes.create', compact('postes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'civilite' => 'required|in:M.,Mme,Mlle',
            'email' => 'required|email|unique:employe,email',
            'mdp' => [
                'required',
                'string',
                'min:12',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
            'idposte' => 'required|exists:posteemploye,idposte'
        ]);

        $personne = Personne::firstOrCreate(
            [
                'nompersonne' => strtoupper($request->nom),
                'prenompersonne' => ucfirst(strtolower($request->prenom))
            ]
        );

        Employe::create([
            'idpersonne' => $personne->idpersonne,
            'idpro' => Auth::id(),
            'idposte' => $request->idposte,
            'civiliteemploye' => $request->civilite,
            'email' => $request->email,
            'mdp' => Hash::make($request->mdp)
        ]);

        return redirect()->route('employes.index')->with('success', 'Employé ajouté avec succès.');
    }

    public function show($id)
    {
        $employe = Employe::with(['personne', 'poste', 'professionnel'])->findOrFail($id);
        return view('employes.show', compact('employe'));
    }

    public function edit($id)
    {
        $employe = Employe::with('personne')->findOrFail($id);
        $postes = PosteEmploye::allCached();
        return view('employes.edit', compact('employe', 'postes'));
    }

    public function update(Request $request, $id)
    {
        $employe = Employe::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'civilite' => 'required|in:M.,Mme,Mlle',
            'email' => 'required|email|unique:employe,email,' . $employe->idemploye . ',idemploye',
            'idposte' => 'required|exists:posteemploye,idposte',
            'mdp' => [
                'nullable',
                'string',
                'min:12',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ]
        ]);

        $employe->personne->update([
            'nompersonne' => strtoupper($request->nom),
            'prenompersonne' => ucfirst(strtolower($request->prenom))
        ]);

        $dataEmploye = [
            'idposte' => $request->idposte,
            'email' => $request->email,
            'civiliteemploye' => $request->civilite,
        ];

        if ($request->filled('mdp')) {
            $dataEmploye['mdp'] = Hash::make($request->mdp);
        }

        $employe->update($dataEmploye);

        return redirect()->route('employes.index')->with('success', 'Informations modifiées avec succès.');
    }

    public function destroy($id)
    {
        try {
            $employe = Employe::findOrFail($id);
            $employe->delete();

            return redirect()->route('employes.index')->with('success', 'Employé supprimé.');

        } catch (\Exception $e) {
            return back()->with('error', 'Impossible de supprimer cet employé car il est lié à des rendez-vous ou des soins dans l\'historique.');
        }
    }
}