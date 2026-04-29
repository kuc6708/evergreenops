<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farm extends Model
{
    protected $fillable = [
        'name', 'slug', 'address', 'city', 'state', 'zip', 'phone', 'email',
        'website', 'timezone', 'season_start_date', 'season_end_date',
        'sales_tax_rate', 'default_reduce_inventory_on_reservation',
    ];

    protected $casts = [
        'season_start_date' => 'date',
        'season_end_date' => 'date',
        'sales_tax_rate' => 'decimal:4',
        'default_reduce_inventory_on_reservation' => 'boolean',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }

    public function fields(): HasMany { return $this->hasMany(Field::class); }
    public function treeSpecies(): HasMany { return $this->hasMany(TreeSpecies::class); }
    public function inventoryLots(): HasMany { return $this->hasMany(InventoryLot::class); }
    public function customers(): HasMany { return $this->hasMany(Customer::class); }
    public function treeTags(): HasMany { return $this->hasMany(TreeTag::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function sales(): HasMany { return $this->hasMany(Sale::class); }
    public function tasks(): HasMany { return $this->hasMany(Task::class); }
    public function expenses(): HasMany { return $this->hasMany(Expense::class); }
}
