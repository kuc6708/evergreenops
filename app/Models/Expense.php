<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = ['farm_id','field_id','vendor','category','description','amount','expense_date','notes'];
    protected $casts = ['amount'=>'decimal:2','expense_date'=>'date'];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function field(): BelongsTo { return $this->belongsTo(Field::class); }
}
