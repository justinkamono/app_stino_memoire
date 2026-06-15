<?php

namespace App\Http\Controllers;

use App\Models\ImportHistory;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'jde_file' => 'required|file|mimes:csv,txt|max:20480', // 20 MB max
        ]);

        $file = $request->file('jde_file');
        $fileName = $file->getClientOriginalName();

        // Stocker le fichier de façon temporaire dans storage/app/imports
        $storagePath = $file->storeAs('imports', 'import_' . time() . '_' . uniqid() . '.csv');

        // LOG HEADERS FOR DEBUGGING
        $handle = fopen(\Illuminate\Support\Facades\Storage::path($storagePath), 'r');
        $headers = fgetcsv($handle, 0, ';');
        \Illuminate\Support\Facades\Log::info("DEBUG HEADERS FROM CONTROLLER: " . json_encode($headers));
        fclose($handle);

        $history = ImportHistory::create([
            'file_name' => $fileName,
            'status' => 'processing',
            'progress_percent' => 0
        ]);

        try {
            $forceWarehouse = null;
            if (auth()->check() && auth()->user()->isManager()) {
                $forceWarehouse = auth()->user()->warehouse;
            }

            // Dispatch the job to process in the background
            \App\Jobs\ProcessCsvImportJob::dispatch(
                $history->id,
                $storagePath,
                ';', // Délimiteur (à adapter si c'est une virgule)
                0,   // Index de la colonne Code Article (Item Number)
                $forceWarehouse
            );

            return response()->json([
                'success' => true, 
                'queued' => true,
                'message' => 'L\'import a démarré en arrière-plan.',
                'history_id' => $history->id
            ]);

        } catch (\Exception $e) {
            $history->update([
                'status' => 'failed',
                'error_message' => substr($e->getMessage(), 0, 255)
            ]);
            Log::error("Erreur Import IA Dispatch: " . $e->getMessage());

            return response()->json(['success' => false, 'message' => 'Erreur lors du traitement.'], 500);
        }
    }

    public function progress($id)
    {
        $history = ImportHistory::findOrFail($id);
        return response()->json($history);
    }

    public function cancel($id)
    {
        $history = ImportHistory::findOrFail($id);
        if (in_array($history->status, ['processing', 'queued'])) {
            $history->update([
                'status' => 'cancelled',
                'error_message' => 'Annulé par l\'utilisateur.'
            ]);
            return response()->json(['success' => true, 'message' => 'L\'importation a été annulée.']);
        }
        
        return response()->json(['success' => false, 'message' => 'Impossible d\'annuler ce traitement.'], 400);
    }
}