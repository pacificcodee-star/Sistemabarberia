<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model
{
    protected $fillable = [
        'key',
        'name',
        'tagline',
        'price',
        'price_unit',
        'duration_days',
        'modules',
        'benefits',
        'featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'modules' => 'array',
        'benefits' => 'array',
        'featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    /** @return list<string> */
    public function moduleKeys(): array
    {
        return array_values(array_unique(array_filter(
            array_map('strval', $this->modules ?? []),
            static fn (string $key): bool => $key !== ''
        )));
    }

    /** @return list<string> */
    public function benefitList(): array
    {
        return array_values(array_filter(
            array_map('strval', $this->benefits ?? []),
            static fn (string $benefit): bool => $benefit !== ''
        ));
    }

    public function priceLabel(): string
    {
        if ((float) $this->price <= 0) {
            return 'Precio a convenir';
        }

        return '$'.number_format((float) $this->price, 0, ',', '.').' / '.$this->price_unit;
    }
}
