<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_si',
        'name_ta',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'category', 'name');
    }

    public function getNameByLanguage($language = 'en')
    {
        return match($language) {
            'si' => $this->name_si ?? $this->name,
            'ta' => $this->name_ta ?? $this->name,
            default => $this->name,
        };
    }

    // Scopes
    public function scopeWithLocalizedName($query, $language = 'en')
    {
        return $query->select('*')->addSelect([
            'localized_name' => match($language) {
                'si' => 'name_si',
                'ta' => 'name_ta',
                default => 'name',
            }
        ]);
    }
}