<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;

class SauvegardeController extends Controller
{
    /**
     * Affiche la liste des sauvegardes disponibles
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Définit le répertoire des sauvegardes
        $backupDir = storage_path('app/backups');
        $sauvegardes = [];

        // Vérifie si le répertoire existe
        if (is_dir($backupDir)) {
            // Récupère tous les fichiers de sauvegarde SQL
            $files = glob($backupDir . '/backup_gestion_scolarite_*.sql');

            // Parcourt chaque fichier pour extraire les informations
            foreach ($files as $file) {
                $sauvegardes[] = [
                    'nom' => basename($file), // Nom du fichier
                    'taille' => $this->formatBytes(filesize($file)), // Taille formatée
                    'date' => Carbon::createFromTimestamp(filemtime($file)), // Date de modification
                    'chemin' => $file // Chemin complet du fichier
                ];
            }

            // Trie les sauvegardes par date décroissante (les plus récentes en premier)
            usort($sauvegardes, function($a, $b) {
                return $b['date']->timestamp - $a['date']->timestamp;
            });
        }

        return view('sauvegardes.index', compact('sauvegardes'));
    }

    /**
     * Crée une nouvelle sauvegarde de la base de données
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function creer()
    {
        // Exécute la commande Artisan pour créer la sauvegarde
        Artisan::call('backup:database');

        return redirect()->route('sauvegardes.index')
            ->with('success', 'Sauvegarde créée avec succès.');
    }

    /**
     * Télécharge un fichier de sauvegarde spécifique
     *
     * @param string $filename Le nom du fichier à télécharger
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
    public function telecharger($filename)
    {
        // Construit le chemin complet du fichier
        $path = storage_path('app/backups/' . $filename);

        // Vérifie si le fichier existe
        if (!file_exists($path)) {
            return redirect()->route('sauvegardes.index')
                ->with('error', 'Fichier de sauvegarde introuvable.');
        }

        // Retourne le fichier en téléchargement
        return response()->download($path);
    }

    /**
     * Supprime un fichier de sauvegarde spécifique
     *
     * @param string $filename Le nom du fichier à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function supprimer($filename)
    {
        // Construit le chemin complet du fichier
        $path = storage_path('app/backups/' . $filename);

        // Vérifie si le fichier existe avant de le supprimer
        if (file_exists($path)) {
            unlink($path); // Supprime le fichier
            return redirect()->route('sauvegardes.index')
                ->with('success', 'Sauvegarde supprimée avec succès.');
        }

        return redirect()->route('sauvegardes.index')
            ->with('error', 'Fichier de sauvegarde introuvable.');
    }

    /**
     * Formate une taille en octets en unités lisibles (KB, MB, GB)
     *
     * @param int $size La taille en octets
     * @param int $precision Le nombre de décimales à afficher
     * @return string La taille formatée avec l'unité
     */
    private function formatBytes($size, $precision = 2)
    {
        // Définit les unités de taille
        $units = ['B', 'KB', 'MB', 'GB'];

        // Convertit la taille en unités supérieures si nécessaire
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }

        // Retourne la taille arrondie avec l'unité appropriée
        return round($size, $precision) . ' ' . $units[$i];
    }
}
