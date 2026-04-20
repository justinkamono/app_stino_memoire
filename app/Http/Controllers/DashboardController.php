<?php

namespace App\Http\Controllers;

use App\Services\PythonIAService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    protected $pythonIAService;

    public function __construct(PythonIAService $pythonIAService)
    {
        $this->pythonIAService = $pythonIAService;
    }

    /**
     * Affiche le dashboard avec l'état du service Python
     */
    public function index(): View
    {
        $pythonServiceStatus = $this->pythonIAService->checkServiceStatus();
        
        return view('dashboard', [
            'pythonServiceStatus' => $pythonServiceStatus
        ]);
    }
}
