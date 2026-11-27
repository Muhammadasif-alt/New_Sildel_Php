<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A piece in the Treasures catalogue, edited in the admin panel (/admin).
 * `content` holds the copy per locale: ['en' => [...], 'pt' => [...]] with the keys used in
 * config/treasures.php (name, summary, material, tag, lead, description, measures, weight,
 * includes, variants). Empty Portuguese fields fall back to English on the site.
 *
 * @property string $slug
 * @property array<string, array<string, mixed>> $content
 */
class Treasure extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'featured' => 'boolean',
            'exclusive' => 'boolean',
            'origin' => 'boolean',
            'care' => 'array',
            'photos' => 'array',
            'content' => 'array',
        ];
    }

    /** @param Builder<Treasure> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('published', true);
    }

    /**
     * The piece as the catalogue arrays in config/treasures.php: shared fields, the English copy
     * and, for another locale, its translated fields on top (empty ones are skipped).
     *
     * @return array<string, mixed>
     */
    public function toCatalogueArray(string $locale, string $defaultLocale): array
    {
        $copy = $this->content[$defaultLocale] ?? [];

        if ($locale !== $defaultLocale) {
            $copy = [...$copy, ...self::filled($this->content[$locale] ?? [])];
        }

        return array_filter([
            'slug' => $this->slug,
            'category' => $this->category,
            'type' => $this->type,
            'family' => $this->family,
            'featured' => $this->featured,
            'exclusive' => $this->exclusive,
            'origin' => $this->origin,
            'tag_tone' => $this->tag_tone,
            'care' => $this->care ?? [],
            'photos' => $this->photos ?? [],
        ], fn ($value) => $value !== null) + $copy;
    }

    /**
     * Fields with a value (lists without blank lines).
     *
     * @param  array<string, mixed>  $fields
     * @return array<string, mixed>
     */
    public static function filled(array $fields): array
    {
        $out = [];
        foreach ($fields as $key => $value) {
            if (is_array($value)) {
                $value = array_values(array_filter($value, fn ($item) => is_array($item) ? array_filter($item) !== [] : trim((string) $item) !== ''));
            }
            if ($value !== null && $value !== '' && $value !== []) {
                $out[$key] = $value;
            }
        }

        return $out;
    }
}
