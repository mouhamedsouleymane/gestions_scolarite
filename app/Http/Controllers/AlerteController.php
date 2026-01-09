<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use Illuminate\Http\Request;

class AlerteController extends Controller
{
    /**
     * Affiche la liste des alertes avec les statistiques
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère les alertes avec les relations inscription et paiement
        // Trie par priorité décroissante et date de création décroissante
        // Pagine les résultats (20 alertes par page)
        $alertes = Alerte::with(['inscription:id,nom,prenom,matricule', 'paiement'])
            ->orderBy('priorite', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Calcule les statistiques des alertes
        $stats = [
            'total' => Alerte::count(), // Total des alertes
            'non_lues' => Alerte::where('lu', false)->count(), // Alertes non lues
            'haute_priorite' => Alerte::where('priorite', 'haute')->where('lu', false)->count() // Alertes haute priorité non lues
        ];

        // Retourne la vue avec les alertes et les statistiques
        return view('alertes.index', compact('alertes', 'stats'));
    }

    /**
     * Marque une alerte spécifique comme lue
     *
     * @param Alerte $alerte L'alerte à marquer comme lue
     * @return \Illuminate\Http\JsonResponse
     */
    public function marquerLu(Alerte $alerte)
    {
        // Met à jour le statut de l'alerte à "lu"
        $alerte->update(['lu' => true]);

        // Retourne une réponse JSON de succès
        return response()->json(['success' => true]);
    }

    /**
     * Marque toutes les alertes non lues comme lues
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function marquerToutLu()
    {
        // Met à jour toutes les alertes non lues en les marquant comme lues
        Alerte::where('lu', false)->update(['lu' => true]);

        // Redirige vers la page précédente avec un message de succès
        return redirect()->back()->with('success', 'Toutes les alertes ont été marquées comme lues.');
    }
}
