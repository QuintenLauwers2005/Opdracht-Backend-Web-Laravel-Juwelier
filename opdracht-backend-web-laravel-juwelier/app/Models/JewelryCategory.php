<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JewelryCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    // One-to-Many: Category has many Products
    /**
     * @return HasMany<JewelryProduct, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(JewelryProduct::class);
    }
}
