<?php

/**
 * Real Estate - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\RealEstate\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Listing extends Model
{
    protected $table = 'contensio_real_estate_listings';

    protected $fillable = [
        'title', 'slug', 'description',
        'listing_type', 'property_type',
        'price', 'currency', 'price_period',
        'bedrooms', 'bathrooms', 'area', 'area_unit', 'year_built',
        'address', 'city', 'region', 'country', 'postal_code', 'latitude', 'longitude',
        'amenities',
        'agent_name', 'agent_email', 'agent_phone',
        'status', 'is_featured', 'views_count',
    ];

    protected $casts = [
        'amenities'   => 'array',
        'is_featured' => 'boolean',
        'price'       => 'decimal:2',
        'latitude'    => 'decimal:7',
        'longitude'   => 'decimal:7',
    ];

    const LISTING_SALE = 'sale';
    const LISTING_RENT = 'rent';

    const STATUS_DRAFT    = 'draft';
    const STATUS_ACTIVE   = 'active';
    const STATUS_SOLD     = 'sold';
    const STATUS_RENTED   = 'rented';
    const STATUS_INACTIVE = 'inactive';

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class, 'listing_id')->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage()
    {
        return $this->hasOne(ListingImage::class, 'listing_id')
                    ->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive($q)    { return $q->where('status', self::STATUS_ACTIVE); }
    public function scopeFeatured($q)  { return $q->where('is_featured', true); }
    public function scopeForSale($q)   { return $q->where('listing_type', self::LISTING_SALE); }
    public function scopeForRent($q)   { return $q->where('listing_type', self::LISTING_RENT); }

    public static function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'listing';
        $slug = $base;
        $i    = 1;
        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . (++$i);
        }
        return $slug;
    }

    public function formattedPrice(): ?string
    {
        if ($this->price === null) return null;

        $amount = $this->currency . ' ' . number_format((float) $this->price, 0);

        if ($this->listing_type === self::LISTING_RENT && $this->price_period !== 'total') {
            return $amount . ' / ' . __('contensio-real-estate::contensio-real-estate.period.' . $this->price_period);
        }

        return $amount;
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT    => 'bg-gray-100 text-gray-700 border border-gray-200',
            self::STATUS_ACTIVE   => 'bg-green-50 text-green-700 border border-green-200',
            self::STATUS_SOLD     => 'bg-blue-50 text-blue-700 border border-blue-200',
            self::STATUS_RENTED   => 'bg-purple-50 text-purple-700 border border-purple-200',
            self::STATUS_INACTIVE => 'bg-red-50 text-red-700 border border-red-200',
            default               => 'bg-gray-100 text-gray-600',
        };
    }

    public function statusLabel(): string
    {
        return __('contensio-real-estate::contensio-real-estate.status.' . $this->status);
    }

    public function listingTypeLabel(): string
    {
        return __('contensio-real-estate::contensio-real-estate.listing_type.' . $this->listing_type);
    }

    public function propertyTypeLabel(): string
    {
        return __('contensio-real-estate::contensio-real-estate.property_type.' . $this->property_type);
    }

    public function locationLine(): string
    {
        return collect([$this->address, $this->city, $this->region, $this->country])
            ->filter()->implode(', ');
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public static function amenitiesOptions(): array
    {
        return [
            'parking', 'garage', 'pool', 'garden', 'balcony', 'terrace',
            'elevator', 'air_conditioning', 'heating', 'furnished',
            'pet_friendly', 'fireplace', 'security', 'gym',
            'laundry', 'dishwasher', 'storage', 'wheelchair_access',
        ];
    }
}
