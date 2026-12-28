<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JewelryProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'stock',
        'jewelry_category_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    // Many-to-One: Product belongs to Category
    /**
     * @return BelongsTo<JewelryCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(JewelryCategory::class, 'jewelry_category_id');
    }
}
