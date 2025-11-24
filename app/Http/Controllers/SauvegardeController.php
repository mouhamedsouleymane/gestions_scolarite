<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;

class SauvegardeController extends Controller
{
    public function index()
    {
        $backupDir = storage_path('app/backups');
        $sauvegardes = [];

        if (is_dir($backupDir)) {
            $files = glob($backupDir . '/backup_gestion_scolarite_*.sql');
            
            foreach ($files as $file) {
                $sauvegardes[] = [
                    'nom' => basename($file),
                    'taille' => $this->formatBytes(filesize($file)),
                    'date' => Carbon::createFromTimestamp(filemtime($file)),
                    'chemin' => $file
                ];
            }
            
            // Trier par date décroissante
            usort($sauvegardes, function($a, $b) {
                return $b['date']->timestamp - $a['date']->timestamp;
            });
        }

        return view('sauvegardes.index', compact('sauvegardes'));
    }

    public function creer()
    {
        Artisan::call('backup:database');
        return redirect()->route('sauvegardes.index')
            ->with('success', 'Sauvegarde créée avec succès.');
    }

    public function telecharger($filename)
    {
        $path = storage_path('app/backups/' . $filename);
        
        if (!file_exists($path)) {
            return redirect()->route('sauvegardes.index')
                ->with('error', 'Fichier de sauvegarde introuvable.');
        }

        return response()->download($path);
    }

    public function supprimer($filename)
    {
        $path = storage_path('app/backups/' . $filename);
        
        if (file_exists($path)) {
            unlink($path);
            return redirect()->route('sauvegardes.index')
                ->with('success', 'Sauvegarde supprimée avec succès.');
        }

        return redirect()->route('sauvegardes.index')
            ->with('error', 'Fichier de sauvegarde introuvable.');
    }

    private function formatBytes($size, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, $precision) . ' ' . $units[$i];
    }
}