<?php

namespace App\Console\Commands;

use App\Models\JournalArticle;
use App\Models\Treasure;
use Illuminate\Console\Command;

/**
 * Copies the Treasures catalogue (config/treasures.php) and the Journal (config/journal.php plus the
 * Markdown bodies in resources/content/{locale}/journal/) into the database for the admin panel.
 * Existing rows are left alone unless --force is given, so edits made in the admin are never lost.
 */
class ImportContent extends Command
{
    protected $signature = 'sildel:import-content {slugs?* : Only these pieces/articles} {--force : Overwrite rows that already exist}';

    protected $description = 'Import the Treasures catalogue and the Journal from the config files into the database';

    /** Treasure fields that are copy (per language); the rest are shared columns. */
    private const TREASURE_COPY = ['name', 'summary', 'material', 'subtitle', 'tag', 'lead', 'description', 'measures', 'weight', 'includes', 'variants'];

    public function handle(): int
    {
        $locales = array_keys(config('sildel.locales'));
        $default = $locales[0];
        $force = (bool) $this->option('force');
        $only = $this->argument('slugs');

        $made = 0;
        foreach (config('treasures.products') as $position => $item) {
            if ($only && ! in_array($item['slug'], $only, true)) {
                continue;
            }
            $content = [$default => $this->only($item, self::TREASURE_COPY)];
            foreach (array_slice($locales, 1) as $locale) {
                $content[$locale] = $this->only(config("treasures.translations.$locale.products.{$item['slug']}", []), self::TREASURE_COPY);
            }

            $made += $this->save(Treasure::class, $item['slug'], [
                'position' => $position + 1,
                'published' => true,
                'category' => $item['category'],
                'type' => $item['type'] ?? null,
                'family' => $item['family'] ?? null,
                'featured' => (bool) ($item['featured'] ?? false),
                'exclusive' => (bool) ($item['exclusive'] ?? false),
                'origin' => (bool) ($item['origin'] ?? false),
                'tag_tone' => $item['tag_tone'] ?? null,
                'care' => $item['care'] ?? [],
                'content' => $content,
            ], $force);
        }
        $this->info("Treasures: $made written, ".count(config('treasures.products'))." in config.");

        $made = 0;
        foreach (config('journal.articles') as $item) {
            $slug = $item['slug'];
            if ($only && ! in_array($slug, $only, true)) {
                continue;
            }
            $content = [];
            foreach ($locales as $locale) {
                $copy = $locale === $default ? $item : config("journal.translations.$locale.$slug", []);
                $copy = array_intersect_key($copy, array_flip(['title', 'seo_title', 'excerpt', 'topic', 'image_alt', 'keywords', 'faq']));
                $file = resource_path("content/$locale/journal/$slug.md");
                if (is_file($file)) {
                    $copy['body'] = file_get_contents($file);
                }
                $content[$locale] = $copy;
            }

            $made += $this->save(JournalArticle::class, $slug, [
                'date' => $item['date'],
                'published' => true,
                'image' => $item['image'] ?? null,
                'content' => $content,
            ], $force);
        }
        $this->info("Journal: $made written, ".count(config('journal.articles'))." in config.");

        return self::SUCCESS;
    }

    /**
     * @param  class-string<Treasure|JournalArticle>  $model
     * @param  array<string, mixed>  $attributes
     */
    private function save(string $model, string $slug, array $attributes, bool $force): int
    {
        $row = $model::query()->where('slug', $slug)->first();

        if ($row && ! $force) {
            return 0;
        }

        $model::query()->updateOrCreate(['slug' => $slug], $attributes);

        return 1;
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  list<string>  $keys
     * @return array<string, mixed>
     */
    private function only(array $item, array $keys): array
    {
        return array_intersect_key($item, array_flip($keys));
    }
}
