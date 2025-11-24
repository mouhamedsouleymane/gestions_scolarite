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
    public function index()
    {
        $user = Auth::user();

        // determine if user is admin (tolerant)
        $isAdmin = false;
        if (is_object($user) && (method_exists($user, 'hasRole') || is_callable([$user, 'hasRole']))) {
            // use call_user_func to avoid static analysis / undefined method issues
            $isAdmin = call_user_func([$user, 'hasRole'], 'Admin') || call_user_func([$user, 'hasRole'], 'admin');
        } elseif (is_object($user) && (method_exists($user, 'isAdmin') || is_callable([$user, 'isAdmin']))) {
            $isAdmin = call_user_func([$user, 'isAdmin']);
        }

        if ($isAdmin) {
            $query = CahierDeTexte::query();
            // optional filter by enseignant for admins
            if ($filterEnseignant = request('enseignant')) {
                $query->where('enseignant_id', $filterEnseignant);
            }
            $enseignant = null;
        } else {
            $enseignant = $user->enseignant ?? null;
            if (!$enseignant) abort(403, 'Pas de profil enseignant');
            $query = CahierDeTexte::where('enseignant_id', $enseignant->id);
        }

        // filtres: recherche, matiere, date range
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

        // export PDF
        if (request()->has('export')) {
            $items = $query->orderByDesc('date_seance')->get();
            $pdf = Pdf::loadView('enseignants.cahier.export', compact('items', 'enseignant'));
            $filename = 'cahier_de_texte_' . ($enseignant->id ?? 'all') . '_' . date('Ymd') . '.pdf';
            return $pdf->download($filename);
        }

        $entries = $query->orderByDesc('date_seance')->paginate(15)->withQueryString();
        return view('enseignants.cahier.index', compact('entries'));
    }

    public function create()
    {
        $matieres = Matiere::select(['id','nom'])->orderBy('nom')->get();
        return view('enseignants.cahier.create', compact('matieres'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        // admin detection (tolerant)
        $isAdmin = false;
        if (is_object($user) && (method_exists($user, 'hasRole') || is_callable([$user, 'hasRole']))) {
            // use call_user_func to avoid static analysis / undefined method issues
            $isAdmin = call_user_func([$user, 'hasRole'], 'Admin') || call_user_func([$user, 'hasRole'], 'admin');
        } elseif (is_object($user) && (method_exists($user, 'isAdmin') || is_callable([$user, 'isAdmin']))) {
            $isAdmin = call_user_func([$user, 'isAdmin']);
        }

        $data = $request->validate([
            'matiere_id' => 'nullable|exists:matieres,id',
            'date_seance' => 'nullable|date',
            'titre' => 'required|string|max:255',
            'contenu' => 'nullable|string',
            'devoirs' => 'nullable|string',
            'ressources' => 'nullable|array',
            'ressources.*' => 'file|max:5120',
            'enseignant_id' => 'nullable|exists:enseignants,id'
        ]);

        // assign enseignant: if admin, allow explicit enseignant_id, otherwise use current user's enseignant
        if (!($isAdmin && !empty($data['enseignant_id']))) {
            $enseignant = $user->enseignant ?? null;
            if (!$enseignant) abort(403, 'Pas de profil enseignant');
            $data['enseignant_id'] = $enseignant->id;
        }
        // if admin provided enseignant_id, keep it as validated

        // handle file uploads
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

        CahierDeTexte::create($data);

        return redirect()->route('enseignants.cahier.index')->with('success', 'Séance enregistrée.');
    }

    public function edit(CahierDeTexte $cahier)
    {
        $this->authorize('update', $cahier);
        $matieres = Matiere::select(['id','nom'])->orderBy('nom')->get();
        return view('enseignants.cahier.edit', compact('cahier','matieres'));
    }

    public function update(Request $request, CahierDeTexte $cahier)
    {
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

        // handle new uploaded resources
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

        $data['ressources'] = array_values(array_filter(array_merge($existing, $uploaded)));

        $cahier->update($data);

        return redirect()->route('enseignants.cahier.index')->with('success', 'Séance mise à jour.');
    }

    // télécharger une ressource (protegé)
    public function downloadResource(CahierDeTexte $cahier, $index)
    {
        $this->authorize('view', $cahier);
        $ressources = $cahier->ressources ?? [];
        $index = (int) $index;
        if (!isset($ressources[$index])) abort(404);
        $path = $ressources[$index];
        if (!Storage::disk('public')->exists($path)) abort(404);
        // use the absolute path and the response()->download helper to avoid calling download() on the Filesystem contract
        $fullPath = Storage::disk('public')->path($path);
        $filename = basename($path);
        return response()->download($fullPath, $filename);
    }

    // supprimer une ressource attachée
    public function removeResource(Request $request, CahierDeTexte $cahier, $index)
    {
        $this->authorize('update', $cahier);
        $ressources = $cahier->ressources ?? [];
        $index = (int) $index;
        if (!isset($ressources[$index])) return back()->with('error', 'Ressource introuvable');
        $path = $ressources[$index];
        // delete file
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        // remove from array and save
        unset($ressources[$index]);
        $cahier->ressources = array_values($ressources);
        $cahier->save();
        return back()->with('success', 'Ressource supprimée');
    }

    public function destroy(CahierDeTexte $cahier)
    {
        $this->authorize('delete', $cahier);
        $cahier->delete();
        return back()->with('success', 'Séance supprimée.');
    }

    public function show(CahierDeTexte $cahier)
    {
        $this->authorize('view', $cahier);
        return view('enseignants.cahier.show', compact('cahier'));
    }
}