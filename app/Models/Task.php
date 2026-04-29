<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = ['farm_id','field_id','assigned_to','title','description','type','due_date','priority','status','completed_at'];
    protected $casts = ['due_date'=>'date','completed_at'=>'datetime'];

    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function field(): BelongsTo { return $this->belongsTo(Field::class); }
    public function assignedUser(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
}
