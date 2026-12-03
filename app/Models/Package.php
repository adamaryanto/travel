<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'location',
        'country',
        'category',
        'duration_days',
        'highlights',
        'image_url',
        'price_per_person',
        'departure_dates',
        'is_active',
    ];

    public const CATEGORIES = ['inbound', 'outbound', 'biztrip', 'transport'];

    public static function categoryLabels(): array
    {
        return [
            'inbound' => 'Inbound',
            'outbound' => 'Outbound',
            'biztrip' => 'Biz Trip',
            'transport' => 'Transport',
        ];
    }

    protected $casts = [
        'duration_days' => 'integer',
        'price_per_person' => 'decimal:2',
        'departure_dates' => 'array',
        'is_active' => 'boolean',
    ];

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function ($value) {
            if (! $value) {
                return null;
            }

            if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '/')) {
                return $value;
            }

            return asset('storage/'.$value);
        });
    }

    public function categoryLabel(): string
    {
        return PackageCategory::where('slug', $this->category)->value('name') ?? $this->category ?? '—';
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
}
