<?php
namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $service)
    {
        $farm = $request->get('current_farm');
        if (!$farm) return redirect()->route('farms.create')->with('info', 'Create your farm to get started.');

        return view('dashboard', [
            'farm' => $farm,
            'metrics' => $service->metrics($farm),
            'recentSales' => $service->recentSales($farm),
            'fieldSummary' => $service->fieldSummary($farm),
            'lowInventory' => $service->lowInventory($farm),
            'openTasks' => $service->openTasks($farm),
            'reservedTags' => $service->reservedTagsNeedingPickup($farm),
        ]);
    }
}
