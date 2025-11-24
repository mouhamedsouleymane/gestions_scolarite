<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Storage;

class GeneratePdfJob implements ShouldQueue
{
    use Queueable;

    protected $paiement;

    /**
     * Create a new job instance.
     */
    public function __construct($paiement)
    {
        $this->paiement = $paiement;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Increase memory limit to handle large PDF generation
        ini_set('memory_limit', '256M');

        $pdf = PDF::loadView('paiements.export', ['paiement' => $this->paiement]);
        $fileName = 'paiement_' . $this->paiement->id . '.pdf';
        Storage::put('public/pdfs/' . $fileName, $pdf->output());
    }
}