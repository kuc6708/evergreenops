<?php
namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function inventoryByField(Request $request)
    {
        $farm = $request->get('current_farm');
        return view('reports.inventory-by-field', [
            'farm' => $farm,
            'data' => $this->reports->inventoryByField($farm),
        ]);
    }

    public function inventoryBySpecies(Request $request)
    {
        $farm = $request->get('current_farm');
        return view('reports.inventory-by-species', [
            'farm' => $farm,
            'data' => $this->reports->inventoryBySpecies($farm),
        ]);
    }

    public function salesByDay(Request $request)
    {
        $farm = $request->get('current_farm');
        $from = Carbon::parse($request->from ?? now()->startOfMonth());
        $to = Carbon::parse($request->to ?? now());
        return view('reports.sales-by-day', [
            'farm' => $farm,
            'data' => $this->reports->salesByDay($farm, $from, $to),
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function reservedTrees(Request $request)
    {
        $farm = $request->get('current_farm');
        return view('reports.reserved-trees', [
            'farm' => $farm,
            'tags' => $this->reports->reservedTrees($farm),
        ]);
    }

    public function lowInventory(Request $request)
    {
        $farm = $request->get('current_farm');
        $threshold = (int) $request->get('threshold', 10);
        return view('reports.low-inventory', [
            'farm' => $farm,
            'lots' => $this->reports->lowInventory($farm, $threshold),
            'threshold' => $threshold,
        ]);
    }
}
