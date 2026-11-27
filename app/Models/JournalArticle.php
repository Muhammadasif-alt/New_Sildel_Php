<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A Journal (blog) article, edited in the admin panel (/admin).
 * `content` holds the copy per locale: ['en' => [...], 'pt' => [...]] with the keys used in
 * config/journal.php (title, seo_title, excerpt, topic, image_alt, keywords, faq) plus `body`,
 * the article text in Markdown. Empty Portuguese fields fall back to English on the site.
 *
 * @property string $slug
 * @property \Illuminate\Support\Carbon $date
 * @property array<string, array<string, mixed>> $content
 */
class JournalArticle extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'published' => 'boolean',
            'content' => 'array',
        ];
    }

    /** @param Builder<JournalArticle> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('published', true);
    }

    /**
     * The article as the arrays in config/journal.php for a locale (body included, as Markdown).
     *
     * @return array<string, mixed>
     */
    public function toJournalArray(string $locale, string $defaultLocale): array
    {
        $copy = $this->content[$defaultLocale] ?? [];

        if ($locale !== $defaultLocale) {
            $copy = [...$copy, ...Treasure::filled($this->content[$locale] ?? [])];
        }

        return [
            'slug' => $this->slug,
            'date' => $this->date->toDateString(),
            'image' => $this->image,
            ...$copy,
        ];
    }
}
