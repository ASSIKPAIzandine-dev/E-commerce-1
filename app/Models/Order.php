<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'order_number',
    'customer_name',
    'customer_email',
    'customer_phone',
    'shipping_address',
    'shipping_city',
    'shipping_zip',
    'shipping_country',
    'notes',
    'status',
    'payment_status',
    'payment_method',
    'subtotal',
    'shipping_fee',
    'discount',
    'total',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUSES = [
        'pending' => 'En attente',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    public const PAYMENT_STATUSES = [
        'pending' => 'En attente',
        'paid' => 'Payée',
        'refunded' => 'Remboursée',
    ];

    public const PAYMENT_METHODS = [
        'card' => 'Carte bancaire',
        'paypal' => 'PayPal',
        'mobile_money' => 'Mobile Money',
        'cod' => 'Paiement à la livraison',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return Attribute<string, never>
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::STATUSES[$this->status] ?? ucfirst($this->status));
    }

    /**
     * @return Attribute<string, never>
     */
    protected function statusColor(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'processing' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            'shipped' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            'delivered' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'cancelled' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-stone-100 text-stone-700 ring-stone-600/20',
        });
    }

    /**
     * @return Attribute<string, never>
     */
    protected function paymentStatusLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::PAYMENT_STATUSES[$this->payment_status] ?? ucfirst($this->payment_status));
    }

    /**
     * @return Attribute<string, never>
     */
    protected function paymentMethodLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst($this->payment_method));
    }

    /**
     * @return Attribute<string, never>
     */
    protected function itemsCount(): Attribute
    {
        return Attribute::get(fn (): int => (int) $this->items->sum('quantity'));
    }
}
