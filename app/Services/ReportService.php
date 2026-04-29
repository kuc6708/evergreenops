<?php
namespace App\Services;

use App\Models\Farm;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function inventoryByField(Farm $farm): Collection
    {
        return $farm->fields()
            ->with(['inventoryLots.treeSpecies'])
            ->get()
            ->map(function ($field) {
                return [
                    'field' => $field,
                    'total_available' => $field->inventoryLots->sum('count_available'),
                    'total_reserved' => $field->inventoryLots->sum('count_reserved'),
                    'total_sold' => $field->inventoryLots->sum('count_sold'),
                    'estimated_value' => $field->inventoryLots->sum(fn($l) => $l->count_available * ($l->estimated_price ?? 0)),
                    'lots' => $field->inventoryLots,
                ];
            });
    }

    public function inventoryBySpecies(Farm $farm): Collection
    {
        $lots = $farm->inventoryLots()->with(['treeSpecies', 'field'])->get();

        return $lots->groupBy('tree_species_id')->map(function ($group) {
            $species = $group->first()->treeSpecies;
            return [
                'species' => $species,
                'total_available' => $group->sum('count_available'),
                'total_reserved' => $group->sum('count_reserved'),
                'total_sold' => $group->sum('count_sold'),
                'estimated_value' => $group->sum(fn($l) => $l->count_available * ($l->estimated_price ?? 0)),
                'lots' => $group,
            ];
        })->values();
    }

    public function inventoryBySizeClass(Farm $farm): Collection
    {
        $lots = $farm->inventoryLots()->with(['treeSpecies'])->get();

        return $lots->groupBy('size_class')->map(function ($group, $sizeClass) {
            return [
                'size_class' => $sizeClass,
                'size_label' => \App\Models\InventoryLot::$sizeClasses[$sizeClass] ?? $sizeClass,
                'total_available' => $group->sum('count_available'),
                'total_reserved' => $group->sum('count_reserved'),
                'total_sold' => $group->sum('count_sold'),
            ];
        })->values();
    }

    public function salesByDay(Farm $farm, Carbon $from, Carbon $to): Collection
    {
        return $farm->sales()
            ->whereBetween('sale_date', [$from->startOfDay(), $to->endOfDay()])
            ->orderBy('sale_date')
            ->get()
            ->groupBy(fn($sale) => $sale->sale_date->toDateString())
            ->map(fn($group, $date) => [
                'date' => $date,
                'count' => $group->count(),
                'total' => $group->sum('total'),
            ])->values();
    }

    public function reservedTrees(Farm $farm): \Illuminate\Database\Eloquent\Collection
    {
        return $farm->treeTags()
            ->with(['customer', 'field', 'treeSpecies'])
            ->where('status', 'reserved')
            ->orderBy('reserved_at')
            ->get();
    }

    public function lowInventory(Farm $farm, int $threshold = 10): \Illuminate\Database\Eloquent\Collection
    {
        return $farm->inventoryLots()
            ->with(['field', 'treeSpecies'])
            ->where('count_available', '<=', $threshold)
            ->orderBy('count_available')
            ->get();
    }
}
