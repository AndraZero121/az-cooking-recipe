<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'summary',
        'instructions',
        'steps',
        'serving_size',
        'prep_minutes',
        'cook_minutes',
        'difficulty',
        'status',
        'approved_by',
        'approved_at',
        'published_at',
        'is_featured',
        'cover_image_path',
        'average_rating',
        'ratings_count',
    ];

    protected $casts = [
        'steps' => 'array',
        'approved_at' => 'datetime',
        'published_at' => 'datetime',
        'is_featured' => 'bool',
        'average_rating' => 'float',
        'ratings_count' => 'int',
    ];

    protected static function booted(): void
    {
        static::saving(function (Recipe $recipe) {
            if (empty($recipe->slug) && filled($recipe->title)) {
                $recipe->slug = static::generateUniqueSlug($recipe->title, $recipe->id);
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function recipeIngredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredients')
            ->withPivot(['quantity', 'unit', 'preparation', 'notes'])
            ->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(RecipeLike::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(RecipeRating::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base ?: Str::random(8);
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

    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image_path && \Storage::disk('public')->exists($this->cover_image_path)) {
            return \Storage::url($this->cover_image_path);
        }

        return asset('images/default-recipe.jpg');
    }

    public function refreshRatingAggregate(): void
    {
        $stats = $this->ratings()
            ->selectRaw('COALESCE(AVG(rating),0) as avg_rating, COUNT(*) as total_ratings')
            ->first();

        $this->forceFill([
            'average_rating' => round($stats->avg_rating, 2),
            'ratings_count' => (int) $stats->total_ratings,
        ])->save();
    }
}
