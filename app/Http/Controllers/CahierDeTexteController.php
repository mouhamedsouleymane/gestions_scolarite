<?php

namespace App\Http\Controllers;

use App\Models\CahierDeTexte;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CahierDeTexteController extends Controller
{
    /**
     * Affiche la liste des entrées du cahier de texte avec filtres
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();

        // Détermine si l'utilisateur est admin (avec gestion d'erreurs tolérante)
        $isAdmin = false;
        if (is_object($user) && (method_exists($user, 'hasRole') || is_callable([$user, 'hasRole']))) {
            // Utilise call_user_func pour éviter les problèmes d'analyse statique
            $isAdmin = call_user_func([$user, 'hasRole'], 'Admin') || call_user_func([$user, 'hasRole'], 'admin');
        } elseif (is_object($user) && (method_exists($user, 'isAdmin') || is_callable([$user, 'isAdmin']))) {
            $isAdmin = call_user_func([$user, 'isAdmin']);
        }

        // Construit la requête selon le rôle de l'utilisateur
        if ($isAdmin) {
            $query = CahierDeTexte::query();
            // Filtre optionnel par enseignant pour les admins
            if ($filterEnseignant = request('enseignant')) {
                $query->where('enseignant_id', $filterEnseignant);
            }
            $enseignant = null;
        } else {
            // Pour les enseignants, filtre par leur propre ID
            $enseignant = $user->enseignant ?? null;
            if (!$enseignant) abort(403, 'Pas de profil enseignant');
            $query = CahierDeTexte::where('enseignant_id', $enseignant->id);
        }

        // Applique les filtres : recherche, matière, plage de dates
        if ($search = request('search')) {
            $query->where('titre', 'like', "%{$search}%")->orWhere('contenu', 'like', "%{$search}%");
        }
        if ($matiere = request('matiere')) {
            $query->where('matiere_id', $matiere);
        }
        if ($from = request('date_from')) {
            $query->whereDate('date_seance', '>=', $from);
        }
        if ($to = request('date_to')) {
            $query->whereDate('date_seance', '<=', $to);
        }

        // Export PDF si demandé
        if (request()->has('export')) {
            $items = $query->orderByDesc('date_seance')->get();
            $pdf = Pdf::loadView('enseignants.cahier.export', compact('items', 'enseignant'));
            $filename = 'cahier_de_texte_' . ($enseignant->id ?? 'all') . '_' . date('Ymd') . '.pdf';
            return $pdf->download($filename);
        }

        // Pagination des résultats (15 par page)
        $entries = $query->orderByDesc('date_seance')->paginate(15)->withQueryString();
        return view('enseignants.cahier.index', compact('entries'));
    }

    /**
     * Affiche le formulaire de création d'une entrée de cahier de texte
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $matieres = Matiere::select(['id','nom'])->orderBy('nom')->get();
        return view('enseignants.cahier.create', compact('matieres'));
    }

    /**
     * Stocke une nouvelle entrée de cahier de texte
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        // Détection admin (tolérante)
        $isAdmin = false;
        if (is_object($user) && (method_exists($user, 'hasRole') || is_callable([$user, 'hasRole']))) {
            $isAdmin = call_user_func([$user, 'hasRole'], 'Admin') || call_user_func([$user, 'hasRole'], 'admin');
        } elseif (is_object($user) && (method_exists($user, 'isAdmin') || is_callable([$user, 'isAdmin']))) {
            $isAdmin = call_user_func([$user, 'isAdmin']);
        }

        // Validation des données
        $data = $request->validate([
            'matiere_id' => 'nullable|exists:matieres,id',
            'date_seance' => 'nullable|date',
            'titre' => 'required|string|max:255',
            'contenu' => 'nullable|string',
            'devoirs' => 'nullable|string',
            'ressources' => 'nullable|array',
            'ressources.*' => 'file|max:5120', // 5MB max par fichier
            'enseignant_id' => 'nullable|exists:enseignants,id'
        ]);

        // Attribution de l'enseignant : admin peut spécifier, sinon utilise l'enseignant courant
        if (!($isAdmin && !empty($data['enseignant_id']))) {
            $enseignant = $user->enseignant ?? null;
            if (!$enseignant) abort(403, 'Pas de profil enseignant');
            $data['enseignant_id'] = $enseignant->id;
        }
        // Si admin a fourni un enseignant_id, le garde tel quel

        // Gestion des uploads de fichiers
        $ressources = [];
        if ($request->hasFile('ressources')) {
            foreach ($request->file('ressources') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('cahier_resources', 'public');
                    $ressources[] = $path;
                }
            }
        }

        if (!empty($ressources)) $data['ressources'] = $ressources;

        // Création de l'entrée
        CahierDeTexte::create($data);

        return redirect()->route('enseignants.cahier.index')->with('success', 'Séance enregistrée.');
    }

    /**
     * Affiche le formulaire d'édition d'une entrée de cahier de texte
     *
     * @param CahierDeTexte $cahier L'entrée à éditer
     * @return \Illuminate\View\View
     */
    public function edit(CahierDeTexte $cahier)
    {
        // Vérifie les autorisations via la politique
        $this->authorize('update', $cahier);
        $matieres = Matiere::select(['id','nom'])->orderBy('nom')->get();
        return view('enseignants.cahier.edit', compact('cahier','matieres'));
    }

    /**
     * Met à jour une entrée de cahier de texte
     *
     * @param Request $request Les données du formulaire
     * @param CahierDeTexte $cahier L'entrée à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, CahierDeTexte $cahier)
    {
        // Vérifie les autorisations via la politique
        $this->authorize('update', $cahier);

        $data = $request->validate([
            'matiere_id' => 'nullable|exists:matieres,id',
            'date_seance' => 'nullable|date',
            'titre' => 'required|string|max:255',
            'contenu' => 'nullable|string',
            'devoirs' => 'nullable|string',
            'ressources' => 'nullable|array',
            'ressources.*' => 'file|max:5120'
        ]);

        // Gestion des nouvelles ressources uploadées
        $existing = $cahier->ressources ?? [];
        $uploaded = [];
        if ($request->hasFile('ressources')) {
            foreach ($request->file('ressources') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('cahier_resources', 'public');
                    $uploaded[] = $path;
                }
            }
        }

        // Fusionne les ressources existantes et nouvelles
        $data['ressources'] = array_values(array_filter(array_merge($existing, $uploaded)));

        $cahier->update($data);

        return redirect()->route('enseignants.cahier.index')->with('success', 'Séance mise à jour.');
    }

    /**
     * Télécharge une ressource attachée à une entrée
     *
     * @param CahierDeTexte $cahier L'entrée contenant la ressource
     * @param int $index L'index de la ressource dans le tableau
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadResource(CahierDeTexte $cahier, $index)
    {
        // Vérifie les autorisations via la politique
        $this->authorize('view', $cahier);
        $ressources = $cahier->ressources ?? [];
        $index = (int) $index;
        if (!isset($ressources[$index])) abort(404);
        $path = $ressources[$index];
        if (!Storage::disk('public')->exists($path)) abort(404);
        // Utilise le chemin absolu et response()->download pour éviter les problèmes
        $fullPath = Storage::disk('public')->path($path);
        $filename = basename($path);
        return response()->download($fullPath, $filename);
    }

    /**
     * Supprime une ressource attachée à une entrée
     *
     * @param Request $request
     * @param CahierDeTexte $cahier L'entrée contenant la ressource
     * @param int $index L'index de la ressource à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeResource(Request $request, CahierDeTexte $cahier, $index)
    {
        // Vérifie les autorisations via la politique
        $this->authorize('update', $cahier);
        $ressources = $cahier->ressources ?? [];
        $index = (int) $index;
        if (!isset($ressources[$index])) return back()->with('error', 'Ressource introuvable');
        $path = $ressources[$index];
        // Supprime le fichier physique
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        // Supprime du tableau et sauvegarde
        unset($ressources[$index]);
        $cahier->ressources = array_values($ressources);
        $cahier->save();
        return back()->with('success', 'Ressource supprimée');
    }

    /**
     * Supprime une entrée de cahier de texte
     *
     * @param CahierDeTexte $cahier L'entrée à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(CahierDeTexte $cahier)
    {
        // Vérifie les autorisations via la politique
        $this->authorize('delete', $cahier);
        $cahier->delete();
        return back()->with('success', 'Séance supprimée.');
    }

    /**
     * Affiche les détails d'une entrée de cahier de texte
     *
     * @param CahierDeTexte $cahier L'entrée à afficher
     * @return \Illuminate\View\View
     */
    public function show(CahierDeTexte $cahier)
    {
        // Vérifie les autorisations via la politique
        $this->authorize('view', $cahier);
        return view('enseignants.cahier.show', compact('cahier'));
    }
}
