<?php
namespace App\Services;

use App\Models\Farm;
use App\Models\InventoryLot;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\TreeTag;
use Illuminate\Support\Carbon;

class SalesService
{
    public function __construct(private TagService $tags) {}

    public function createSale(Farm $farm, array $data): Sale
    {
        $saleNumber = $this->nextSaleNumber($farm);

        return Sale::create([
            'farm_id' => $farm->id,
            'customer_id' => $data['customer_id'] ?? null,
            'sale_number' => $saleNumber,
            'sale_date' => Carbon::now(),
            'subtotal' => 0,
            'tax' => 0,
            'discount' => $data['discount'] ?? 0,
            'total' => 0,
            'payment_method' => $data['payment_method'],
            'payment_status' => 'paid',
            'notes' => $data['notes'] ?? null,
        ]);
    }

    public function addTreeTagItem(Sale $sale, TreeTag $tag): SaleItem
    {
        $item = SaleItem::create([
            'sale_id' => $sale->id,
            'farm_id' => $sale->farm_id,
            'tree_tag_id' => $tag->id,
            'item_type' => 'tree',
            'description' => "{$tag->treeSpecies->common_name} #{$tag->tag_number}" . ($tag->size_feet ? " ({$tag->size_feet}')" : ''),
            'quantity' => 1,
            'unit_price' => $tag->price,
            'total' => $tag->price,
        ]);

        $this->tags->sell($tag, $sale);

        return $item;
    }

    public function addInventoryTreeItem(Sale $sale, InventoryLot $lot, int $quantity, float $unitPrice): SaleItem
    {
        $total = $quantity * $unitPrice;
        $item = SaleItem::create([
            'sale_id' => $sale->id,
            'farm_id' => $sale->farm_id,
            'inventory_lot_id' => $lot->id,
            'item_type' => 'tree',
            'description' => "{$lot->treeSpecies->common_name} {$lot->size_label} (untagged)",
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total' => $total,
        ]);

        app(InventoryService::class)->adjustInventoryForUntaggedSale($lot, $quantity);

        return $item;
    }

    public function addProductItem(Sale $sale, Product $product, int $quantity): SaleItem
    {
        $total = $quantity * $product->unit_price;
        $item = SaleItem::create([
            'sale_id' => $sale->id,
            'farm_id' => $sale->farm_id,
            'product_id' => $product->id,
            'item_type' => $product->type,
            'description' => $product->name,
            'quantity' => $quantity,
            'unit_price' => $product->unit_price,
            'total' => $total,
        ]);

        $product->quantity_sold += $quantity;
        $product->quantity_on_hand = max(0, $product->quantity_on_hand - $quantity);
        $product->save();

        return $item;
    }

    public function calculateTotals(Sale $sale): Sale
    {
        $sale->load('items');
        $subtotal = $sale->items->sum('total');
        $taxRate = $sale->farm->sales_tax_rate ?? 0;
        $tax = round($subtotal * $taxRate / 100, 2);
        $total = $subtotal + $tax - ($sale->discount ?? 0);

        $sale->subtotal = $subtotal;
        $sale->tax = $tax;
        $sale->total = max(0, $total);
        $sale->save();

        return $sale;
    }

    private function nextSaleNumber(Farm $farm): string
    {
        $last = $farm->sales()->orderByDesc('id')->value('sale_number');
        if ($last && preg_match('/(\d+)$/', $last, $m)) {
            $next = intval($m[1]) + 1;
        } else {
            $next = 1;
        }
        return 'SALE-' . str_pad($next, 5, '0', STR_PAD_LEFT);
    }
}
