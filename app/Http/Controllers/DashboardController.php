<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Kunin lahat ng bilang kada PStatus
        $pstatusData = DB::table('alphalist')
            ->select('PStatus', DB::raw('COUNT(*) as total'))
            ->groupBy('PStatus')
            ->pluck('total', 'PStatus');

        // I-convert para siguradong may 0 value kung walang laman yung isang status
        $statuses = ['Active', 'Retired', 'On training', 'Suspended'];
        $pstatusCounts = [];

        foreach ($statuses as $status) {
            $pstatusCounts[$status] = $pstatusData[$status] ?? 0;
        }

        return view('index', [
            'pstatusData' => $pstatusCounts
        ]);
    }
}
