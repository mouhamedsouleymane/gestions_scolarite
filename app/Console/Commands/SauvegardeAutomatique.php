<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\{DB, Storage};
use Carbon\Carbon;

class SauvegardeAutomatique extends Command
{
    protected $signature = 'backup:database {--keep=7 : Nombre de sauvegardes à conserver}';
    protected $description = 'Effectuer une sauvegarde automatique de la base de données';

    public function handle()
    {
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "backup_gestion_scolarite_{$timestamp}.sql";
        $path = storage_path("app/backups/{$filename}");

        // Créer le dossier backups s'il n'existe pas
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        // Sauvegarde alternative sans mysqldump
        try {
            $tables = DB::select('SHOW TABLES');
            $sql = "-- Sauvegarde générée le " . now() . "\n\n";
            
            foreach ($tables as $table) {
                $tableName = array_values((array) $table)[0];
                $sql .= "-- Table: {$tableName}\n";
                $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`")[0];
                $sql .= $createTable->{'Create Table'} . ";\n\n";
            }
            
            file_put_contents($path, $sql);
            $this->info("Sauvegarde créée: {$filename}");
            
            // Nettoyer les anciennes sauvegardes
            $this->nettoyerAnciennesSauvegardes($this->option('keep'));
        } catch (\Exception $e) {
            $this->error("Erreur lors de la sauvegarde: " . $e->getMessage());
        }
    }

    private function nettoyerAnciennesSauvegardes($keep)
    {
        $backupDir = storage_path('app/backups');
        $files = glob($backupDir . '/backup_gestion_scolarite_*.sql');
        
        if (count($files) > $keep) {
            // Trier par date de modification
            usort($files, function($a, $b) {
                return filemtime($a) - filemtime($b);
            });
            
            // Supprimer les plus anciens
            $toDelete = array_slice($files, 0, count($files) - $keep);
            foreach ($toDelete as $file) {
                unlink($file);
                $this->info("Ancienne sauvegarde supprimée: " . basename($file));
            }
        }
    }
}