<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TreeTag extends Model
{
    protected $fillable = [
        'farm_id','field_id','inventory_lot_id','tree_species_id','customer_id',
        'tag_number','size_feet','price','status','reserved_at','sold_at','notes',
    ];
    protected $casts = ['size_feet'=>'decimal:1','price'=>'decimal:2','reserved_at'=>'datetime','sold_at'=>'datetime'];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function field(): BelongsTo { return $this->belongsTo(Field::class); }
    public function inventoryLot(): BelongsTo { return $this->belongsTo(InventoryLot::class); }
    public function treeSpecies(): BelongsTo { return $this->belongsTo(TreeSpecies::class); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function saleItems(): HasMany { return $this->hasMany(SaleItem::class); }

    public function isAvailable(): bool { return $this->status === 'available'; }
    public function isReserved(): bool { return $this->status === 'reserved'; }
    public function isSold(): bool { return $this->status === 'sold'; }
}
