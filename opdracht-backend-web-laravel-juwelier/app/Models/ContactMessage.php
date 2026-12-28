<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class ContactMessage extends Model
{
    // Prunable: 'php artisan model:prune' (dagelijks via de scheduler) verwijdert
    // berichten die ouder zijn dan de bewaartermijn (privacy / GDPR).
    use HasFactory, Prunable;

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'is_read',
    ];

    /**
     * @return Builder<self>
     */
    public function prunable(): Builder
    {
        return self::where('created_at', '<', now()->subMonths(config('shop.contact_retention_months')));
    }

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }
}
