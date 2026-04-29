<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    protected $fillable = ['farm_id','name','code','acres','status','latitude','longitude','map_notes','notes'];
    protected $casts = ['acres'=>'decimal:2','latitude'=>'decimal:7','longitude'=>'decimal:7'];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function inventoryLots(): HasMany { return $this->hasMany(InventoryLot::class); }
    public function treeTags(): HasMany { return $this->hasMany(TreeTag::class); }
    public function tasks(): HasMany { return $this->hasMany(Task::class); }

    public function getTotalAvailableAttribute(): int { return $this->inventoryLots->sum('count_available'); }
    public function getTotalReservedAttribute(): int { return $this->inventoryLots->sum('count_reserved'); }
    public function getTotalSoldAttribute(): int { return $this->inventoryLots->sum('count_sold'); }
    public function getEstimatedValueAttribute(): float { return $this->inventoryLots->sum(fn($l) => $l->count_available * ($l->estimated_price ?? 0)); }
}
