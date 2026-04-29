<?php
namespace App\Services;

use App\Models\Customer;
use App\Models\Farm;
use App\Models\Field;
use App\Models\Sale;
use App\Models\TreeTag;
use Illuminate\Support\Carbon;

class TagService
{
    public function __construct(private InventoryService $inventory) {}

    public function reserve(TreeTag $tag, Customer $customer): TreeTag
    {
        if (!$tag->isAvailable()) {
            throw new \RuntimeException("Tag {$tag->tag_number} is not available for reservation.");
        }

        $tag->status = 'reserved';
        $tag->customer_id = $customer->id;
        $tag->reserved_at = Carbon::now();
        $tag->save();

        $this->inventory->adjustInventoryForReservation($tag);

        return $tag->fresh();
    }

    public function sell(TreeTag $tag, ?Sale $sale = null): TreeTag
    {
        if ($tag->isSold()) {
            throw new \RuntimeException("Tag {$tag->tag_number} is already sold.");
        }

        $wasReserved = $tag->isReserved();
        $tag->status = 'sold';
        $tag->sold_at = Carbon::now();
        $tag->save();

        $tag->wasReserved = $wasReserved;
        $this->inventory->adjustInventoryForSale($tag);

        return $tag->fresh();
    }

    public function cancel(TreeTag $tag): TreeTag
    {
        if ($tag->isSold()) {
            throw new \RuntimeException("Cannot cancel a sold tag.");
        }

        $wasReserved = $tag->isReserved();
        $tag->status = 'cancelled';
        $tag->customer_id = null;
        $tag->reserved_at = null;
        $tag->save();

        if ($wasReserved) {
            $this->inventory->reverseInventoryForCancelledTag($tag);
        }

        return $tag->fresh();
    }

    public function bulkCreateTags(Farm $farm, Field $field, string $prefix, int $start, int $end, float $price, int $speciesId): int
    {
        $created = 0;
        for ($i = $start; $i <= $end; $i++) {
            $tagNumber = $prefix . str_pad($i, 3, '0', STR_PAD_LEFT);
            $exists = TreeTag::where('farm_id', $farm->id)->where('tag_number', $tagNumber)->exists();
            if (!$exists) {
                TreeTag::create([
                    'farm_id' => $farm->id,
                    'field_id' => $field->id,
                    'tree_species_id' => $speciesId,
                    'tag_number' => $tagNumber,
                    'price' => $price,
                    'status' => 'available',
                ]);
                $created++;
            }
        }
        return $created;
    }
}
