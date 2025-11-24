<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use Illuminate\Http\Request;

class AlerteController extends Controller
{
    public function index()
    {
        $alertes = Alerte::with(['inscription:id,nom,prenom,matricule', 'paiement'])
            ->orderBy('priorite', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total' => Alerte::count(),
            'non_lues' => Alerte::where('lu', false)->count(),
            'haute_priorite' => Alerte::where('priorite', 'haute')->where('lu', false)->count()
        ];

        return view('alertes.index', compact('alertes', 'stats'));
    }

    public function marquerLu(Alerte $alerte)
    {
        $alerte->update(['lu' => true]);
        return response()->json(['success' => true]);
    }

    public function marquerToutLu()
    {
        Alerte::where('lu', false)->update(['lu' => true]);
        return redirect()->back()->with('success', 'Toutes les alertes ont été marquées comme lues.');
    }
}