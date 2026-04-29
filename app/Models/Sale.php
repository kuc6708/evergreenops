<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'farm_id','customer_id','sale_number','sale_date',
        'subtotal','tax','discount','total','payment_method','payment_status','notes',
    ];
    protected $casts = ['sale_date'=>'datetime','subtotal'=>'decimal:2','tax'=>'decimal:2','discount'=>'decimal:2','total'=>'decimal:2'];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function items(): HasMany { return $this->hasMany(SaleItem::class); }
}
