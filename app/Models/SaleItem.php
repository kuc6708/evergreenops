<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = ['sale_id','farm_id','product_id','tree_tag_id','inventory_lot_id','item_type','description','quantity','unit_price','total'];
    protected $casts = ['quantity'=>'integer','unit_price'=>'decimal:2','total'=>'decimal:2'];

    public function sale(): BelongsTo { return $this->belongsTo(Sale::class); }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function treeTag(): BelongsTo { return $this->belongsTo(TreeTag::class); }
    public function inventoryLot(): BelongsTo { return $this->belongsTo(InventoryLot::class); }
}
