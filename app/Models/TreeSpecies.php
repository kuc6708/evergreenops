<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TreeSpecies extends Model
{
    protected $fillable = ['farm_id','common_name','scientific_name','default_price','active'];
    protected $casts = ['default_price'=>'decimal:2','active'=>'boolean'];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function inventoryLots(): HasMany { return $this->hasMany(InventoryLot::class); }
    public function treeTags(): HasMany { return $this->hasMany(TreeTag::class); }
}
