<?php
namespace App\Services;

use App\Models\Farm;
use App\Models\InventoryLot;
use App\Models\SaleItem;
use App\Models\TreeTag;

class InventoryService
{
    public function adjustInventoryForReservation(TreeTag $tag): void
    {
        if (!$tag->inventoryLot) return;
        if (!$tag->farm->default_reduce_inventory_on_reservation) return;

        $lot = $tag->inventoryLot;
        $lot->count_available = max(0, $lot->count_available - 1);
        $lot->count_reserved = $lot->count_reserved + 1;
        $lot->save();
    }

    public function adjustInventoryForSale(TreeTag $tag): void
    {
        if (!$tag->inventoryLot) return;
        $lot = $tag->inventoryLot;

        if ($tag->wasReserved ?? false) {
            $lot->count_reserved = max(0, $lot->count_reserved - 1);
        } else {
            $lot->count_available = max(0, $lot->count_available - 1);
        }
        $lot->count_sold = $lot->count_sold + 1;
        $lot->save();
    }

    public function adjustInventoryForUntaggedSale(InventoryLot $lot, int $quantity): void
    {
        $lot->count_available = max(0, $lot->count_available - $quantity);
        $lot->count_sold = $lot->count_sold + $quantity;
        $lot->save();
    }

    public function reverseInventoryForCancelledTag(TreeTag $tag): void
    {
        if (!$tag->inventoryLot) return;
        $lot = $tag->inventoryLot;
        $lot->count_reserved = max(0, $lot->count_reserved - 1);
        if ($tag->farm->default_reduce_inventory_on_reservation) {
            $lot->count_available = $lot->count_available + 1;
        }
        $lot->save();
    }

    public function getLowInventoryLots(Farm $farm): \Illuminate\Database\Eloquent\Collection
    {
        return $farm->inventoryLots()
            ->with(['field', 'treeSpecies'])
            ->where('count_available', '<=', 5)
            ->where('count_available', '>', 0)
            ->orderBy('count_available')
            ->get();
    }

    public function getAvailableCount(Farm $farm): int
    {
        return $farm->inventoryLots()->sum('count_available');
    }
}
