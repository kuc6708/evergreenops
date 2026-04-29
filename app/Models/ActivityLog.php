<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = ['farm_id','user_id','subject_type','subject_id','action','description'];
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
