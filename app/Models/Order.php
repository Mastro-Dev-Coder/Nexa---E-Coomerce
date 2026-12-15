<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'number', 'status', 'full_name', 'email', 'phone', 'address', 'city',
    'postal_code', 'country', 'payment_method', 'subtotal', 'shipping_cost', 'total', 'notes',
])]
class Order extends Model
{
    public const STATUSES = ['In lavorazione', 'Spedito', 'Consegnato', 'Annullato'];

    public const PAYMENT_METHODS = ['card' => 'Carta di credito', 'cod' => 'Pagamento alla consegna'];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }
}
