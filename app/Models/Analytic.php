<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Analytic extends Model
{
    /**
     * Analytics are append-only, we only keep created_at.
     */
    public const UPDATED_AT = null;

    public const KEY_PAGE_VIEWED = 'page.viewed';

    public const KEY_CATALOG_VIEWED = 'catalog.viewed';

    public const KEY_CATALOG_SEARCHED = 'catalog.searched';

    public const KEY_PRODUCT_VIEWED = 'product.viewed';

    public const KEY_CART_VIEWED = 'cart.viewed';

    public const KEY_CART_ITEM_ADDED = 'cart.item_added';

    public const KEY_CART_QUANTITY_UPDATED = 'cart.quantity_updated';

    public const KEY_CART_ITEM_REMOVED = 'cart.item_removed';

    public const KEY_CHECKOUT_STARTED = 'checkout.started';

    public const KEY_ORDER_PLACED = 'order.placed';

    public const KEY_ORDER_VIEWED = 'order.viewed';

    public const KEY_ORDER_STATUS_UPDATED = 'order.status_updated';

    public const KEY_ORDER_CANCELLED = 'order.cancelled';

    public const KEY_USER_REGISTERED = 'user.registered';

    public const KEY_USER_LOGIN = 'user.login';

    public const KEY_USER_LOGOUT = 'user.logout';

    public const KEY_USER_UPDATED = 'user.updated';

    public const KEY_USER_DELETED = 'user.deleted';

    /**
     * Every key the application can track.
     *
     * @var array<string, string>
     */
    public const KEYS = [
        self::KEY_PAGE_VIEWED => 'Portada vista',
        self::KEY_CATALOG_VIEWED => 'Catálogo abierto',
        self::KEY_CATALOG_SEARCHED => 'Búsqueda / filtro',
        self::KEY_PRODUCT_VIEWED => 'Producto visto',
        self::KEY_CART_VIEWED => 'Cesta consultada',
        self::KEY_CART_ITEM_ADDED => 'Añadido a la cesta',
        self::KEY_CART_QUANTITY_UPDATED => 'Cantidad actualizada',
        self::KEY_CART_ITEM_REMOVED => 'Quitado de la cesta',
        self::KEY_CHECKOUT_STARTED => 'Checkout iniciado',
        self::KEY_ORDER_PLACED => 'Compra completada',
        self::KEY_ORDER_VIEWED => 'Pedido consultado',
        self::KEY_ORDER_STATUS_UPDATED => 'Estado actualizado',
        self::KEY_ORDER_CANCELLED => 'Pedido cancelado',
        self::KEY_USER_REGISTERED => 'Cuenta creada',
        self::KEY_USER_LOGIN => 'Sesión iniciada',
        self::KEY_USER_LOGOUT => 'Sesión cerrada',
        self::KEY_USER_UPDATED => 'Cuenta actualizada',
        self::KEY_USER_DELETED => 'Cuenta eliminada',
    ];

    /**
     * @var array<string, string>
     */
    public const EVENT_LABELS = self::KEYS;

    protected $fillable = [
        'user_id',
        'key',
        'session_id',
        'product_id',
        'order_id',
        'metadata',
        'url',
        'path',
        'referrer',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'created_at' => 'datetime',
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
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Human friendly label for a tracked key.
     */
    public static function labelFor(string $key): string
    {
        return self::KEYS[$key] ?? (string) str($key)
            ->replace('.', ' ')
            ->replace('_', ' ')
            ->ucfirst();
    }

    public function label(): string
    {
        return static::labelFor($this->key);
    }

    /**
     * Badge colour used for a tracked key.
     */
    public static function colorFor(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'catalog.') => 'info',
            str_starts_with($key, 'product.') => 'info',
            str_starts_with($key, 'cart.') => 'warning',
            str_starts_with($key, 'checkout.') => 'primary',
            $key === self::KEY_ORDER_CANCELLED => 'danger',
            str_starts_with($key, 'order.') => 'success',
            str_starts_with($key, 'user.') => 'gray',
            default => 'gray',
        };
    }
}
