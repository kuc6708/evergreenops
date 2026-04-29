<?php
namespace App\Services;

use App\Models\Farm;
use Illuminate\Support\Carbon;

class DashboardService
{
    public function metrics(Farm $farm): array
    {
        $season = $this->seasonDates($farm);

        $totalAvailable = $farm->inventoryLots()->sum('count_available');
        $totalReserved = $farm->inventoryLots()->sum('count_reserved');
        $totalSold = $farm->inventoryLots()->sum('count_sold');

        $revenue = $farm->sales()
            ->whereBetween('sale_date', [$season['start'], $season['end']])
            ->sum('total');

        $treeRevenue = $farm->sales()
            ->join('sale_items', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sale_items.item_type', 'tree')
            ->whereBetween('sale_date', [$season['start'], $season['end']])
            ->sum('sale_items.total');

        $treeSaleCount = $farm->sales()
            ->join('sale_items', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sale_items.item_type', 'tree')
            ->whereBetween('sale_date', [$season['start'], $season['end']])
            ->count('sale_items.id');

        $avgTreePrice = $treeSaleCount > 0 ? round($treeRevenue / $treeSaleCount, 2) : 0;

        return [
            'total_available' => $totalAvailable,
            'total_sold' => $totalSold,
            'total_reserved' => $totalReserved,
            'season_revenue' => $revenue,
            'avg_tree_price' => $avgTreePrice,
            'low_inventory_count' => $farm->inventoryLots()->where('count_available', '<=', 5)->where('count_available', '>', 0)->count(),
            'open_tasks' => $farm->tasks()->whereIn('status', ['open', 'in_progress'])->count(),
        ];
    }

    public function recentSales(Farm $farm, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return $farm->sales()
            ->with(['customer', 'items'])
            ->orderByDesc('sale_date')
            ->limit($limit)
            ->get();
    }

    public function fieldSummary(Farm $farm): \Illuminate\Database\Eloquent\Collection
    {
        return $farm->fields()
            ->with(['inventoryLots.treeSpecies'])
            ->where('status', 'active')
            ->get();
    }

    public function lowInventory(Farm $farm, int $threshold = 10): \Illuminate\Database\Eloquent\Collection
    {
        return $farm->inventoryLots()
            ->with(['field', 'treeSpecies'])
            ->where('count_available', '<=', $threshold)
            ->where('count_available', '>', 0)
            ->orderBy('count_available')
            ->get();
    }

    public function openTasks(Farm $farm, int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return $farm->tasks()
            ->with(['field', 'assignedUser'])
            ->whereIn('status', ['open', 'in_progress'])
            ->orderBy('priority', 'desc')
            ->orderBy('due_date')
            ->limit($limit)
            ->get();
    }

    public function reservedTagsNeedingPickup(Farm $farm): \Illuminate\Database\Eloquent\Collection
    {
        return $farm->treeTags()
            ->with(['customer', 'field', 'treeSpecies'])
            ->where('status', 'reserved')
            ->orderBy('reserved_at')
            ->get();
    }

    private function seasonDates(Farm $farm): array
    {
        $year = Carbon::now()->year;
        $start = $farm->season_start_date ?? Carbon::create($year, 11, 1);
        $end = $farm->season_end_date ?? Carbon::create($year, 12, 31);
        return ['start' => $start, 'end' => $end];
    }
}
