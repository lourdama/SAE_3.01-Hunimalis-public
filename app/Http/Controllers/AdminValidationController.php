<?php

namespace App\Http\Controllers;

use App\Models\ValidationRendezvous;
use App\Models\Professionnel;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminValidationController extends Controller
{
    public function index()
    {
        $demandesRdv = ValidationRendezvous::with('professionnel')
            ->where('statut', 'propose')
            ->orderBy('daterdv')
            ->get();

        $visitesEnAttente = ValidationRendezvous::with('professionnel')
            ->where('statut', 'confirme')
            ->orderBy('daterdv')
            ->get();

        $professionnels = Professionnel::orderBy('idpro', 'desc')->get();

        return view('admin.validation.index', compact('demandesRdv', 'visitesEnAttente', 'professionnels'));
    }

    public function confirmDate($id)
    {
        $rdv = ValidationRendezvous::findOrFail($id);
        
        $rdv->update(['statut' => 'confirme']);

        return redirect()->back()->with('success', 'Date du rendez-vous confirmée. La visite est programmée.');
    }

    public function rejectDate($id)
    {
        $rdv = ValidationRendezvous::findOrFail($id);
        
        $rdv->update(['statut' => 'refuse']);

        return redirect()->back()->with('success', 'Date refusée. Le professionnel devra faire une nouvelle demande.');
    }

    public function acceptPro($id)
    {
        $rdv = ValidationRendezvous::with('professionnel')->findOrFail($id);

        $rdv->update(['statut' => 'termine']);

        $rdv->professionnel->update([
            'statut_validation' => 'Validé',
            'date_validation'   => Carbon::now()
        ]);

        return redirect()->back()->with('success', 'Le professionnel a été validé officiellement.');
    }

    public function refusePro($id)
    {
        $rdv = ValidationRendezvous::with('professionnel')->findOrFail($id);

        $rdv->update(['statut' => 'termine']);

        $rdv->professionnel->update([
            'statut_validation' => 'Refusé',
            'date_validation'   => Carbon::now()
        ]);

        return redirect()->back()->with('success', 'Le professionnel a été refusé.');
    }
}