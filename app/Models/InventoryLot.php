<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryLot extends Model
{
    protected $fillable = [
        'farm_id','field_id','tree_species_id','size_class','grade',
        'count_available','count_reserved','count_sold','count_removed',
        'estimated_price','planting_year','notes',
    ];
    protected $casts = [
        'count_available'=>'integer','count_reserved'=>'integer',
        'count_sold'=>'integer','count_removed'=>'integer','estimated_price'=>'decimal:2',
    ];

    public static array $sizeClasses = [
        'seedling'=>'Seedling','3_4'=>"3-4'","4_5"=>"4-5'","5_6"=>"5-6'",
        '6_7'=>"6-7'","7_8"=>"7-8'","8_9"=>"8-9'","9_plus"=>"9'+",
    ];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function field(): BelongsTo { return $this->belongsTo(Field::class); }
    public function treeSpecies(): BelongsTo { return $this->belongsTo(TreeSpecies::class); }
    public function treeTags(): HasMany { return $this->hasMany(TreeTag::class); }

    public function getSizeLabelAttribute(): string { return self::$sizeClasses[$this->size_class] ?? $this->size_class; }
    public function getEstimatedValueAttribute(): float { return $this->count_available * ($this->estimated_price ?? 0); }
}
