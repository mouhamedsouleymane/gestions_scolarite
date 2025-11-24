<?php
/**
 * Script pour générer la documentation PDF
 * Utilise DomPDF pour convertir le HTML en PDF
 */

require_once '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Configuration DomPDF
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);
$options->set('isFontSubsettingEnabled', true);

$dompdf = new Dompdf($options);

// Lire le fichier HTML
$html = file_get_contents(__DIR__ . '/index.html');

// Charger le HTML dans DomPDF
$dompdf->loadHtml($html);

// Définir le format de page
$dompdf->setPaper('A4', 'portrait');

// Générer le PDF
$dompdf->render();

// Sauvegarder le PDF
$output = $dompdf->output();
file_put_contents(__DIR__ . '/Documentation-Gestion-Scolaire.pdf', $output);

echo "Documentation PDF générée avec succès : Documentation-Gestion-Scolaire.pdf\n";
?>