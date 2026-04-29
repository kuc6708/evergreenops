<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'farm_id','first_name','last_name','email','phone',
        'address','city','state','zip','marketing_opt_in','notes',
    ];
    protected $casts = ['marketing_opt_in'=>'boolean'];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function treeTags(): HasMany { return $this->hasMany(TreeTag::class); }
    public function sales(): HasMany { return $this->hasMany(Sale::class); }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}") ?: 'Walk-in Customer';
    }
}
