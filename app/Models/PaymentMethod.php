<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'type',
        'card_number_last4',
        'card_holder',
        'card_expiry',
        'is_default',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    /**
     * Return a nicely formatted display name for the payment method.
     * e.g. "Visa •••• 4242" or "PromptPay"
     */
    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $label = match ($this->type) {
                    'visa'       => 'Visa',
                    'mastercard' => 'Mastercard',
                    'promptpay'  => 'PromptPay',
                    'truemoney'  => 'TrueMoney',
                    default      => ucfirst($this->type),
                };

                if ($this->card_number_last4) {
                    return "{$label} •••• {$this->card_number_last4}";
                }

                return $label;
            }
        );
    }

    /**
     * Return a CSS / icon class string based on the payment type.
     * Callers can use this with Font Awesome or a custom icon set.
     */
    protected function cardIcon(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->type) {
                'visa'       => 'fa-cc-visa',
                'mastercard' => 'fa-cc-mastercard',
                'promptpay'  => 'fa-qrcode',
                'truemoney'  => 'fa-wallet',
                default      => 'fa-credit-card',
            }
        );
    }
}
