<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'default_unit',
        'unit_hints',
        'is_available',
    ];

    protected $casts = [
        'unit_hints' => 'array',
        'is_available' => 'bool',
    ];

    protected static function booted(): void
    {
        static::saving(function (Ingredient $ingredient) {
            if (empty($ingredient->slug) && filled($ingredient->name)) {
                $ingredient->slug = static::generateUniqueSlug($ingredient->name, $ingredient->id);
            }
        });
    }

    public function recipeIngredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class);
    }

    protected static function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base ?: Str::random(6);
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
