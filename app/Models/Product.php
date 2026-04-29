<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['farm_id','name','type','unit_price','quantity_on_hand','quantity_sold','low_stock_threshold','active'];
    protected $casts = ['unit_price'=>'decimal:2','quantity_on_hand'=>'integer','quantity_sold'=>'integer','low_stock_threshold'=>'integer','active'=>'boolean'];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function saleItems(): HasMany { return $this->hasMany(SaleItem::class); }
    public function isLowStock(): bool { return $this->low_stock_threshold > 0 && $this->quantity_on_hand <= $this->low_stock_threshold; }
}
