<?php

namespace App\Content;

use App\Models\JournalArticle;
use App\Models\Treasure;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * The site's content with the Treasures catalogue and the Journal read from the database, so they
 * can be edited in the admin panel (/admin). Everything else (pages, navigation, home) still comes
 * from the config files. Until the tables exist and hold rows (`php artisan migrate` and
 * `php artisan sildel:import-content`), it falls back to config/treasures.php and config/journal.php.
 */
class DatabaseContentRepository extends ConfigContentRepository
{
    /** @var array<string, bool> */
    private array $ready = [];

    /** @var array<string, list<array<string, mixed>>> */
    private array $articles = [];

    protected function catalogueItems(string $locale): array
    {
        if (! $this->tableReady('treasures')) {
            return parent::catalogueItems($locale);
        }

        return Treasure::published()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (Treasure $treasure) => $treasure->toCatalogueArray($locale, $this->defaultLocale()))
            ->all();
    }

    protected function articleItems(string $locale): array
    {
        if (! $this->tableReady('journal_articles')) {
            return parent::articleItems($locale);
        }

        return $this->articles[$locale] ??= JournalArticle::published()
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (JournalArticle $article) => $article->toJournalArray($locale, $this->defaultLocale()))
            ->all();
    }

    protected function articleBody(string $slug, string $locale): ?string
    {
        if (! $this->tableReady('journal_articles')) {
            return parent::articleBody($slug, $locale);
        }

        foreach ($this->articleItems($locale) as $item) {
            if ($item['slug'] === $slug) {
                $markdown = trim((string) ($item['body'] ?? ''));

                return $markdown === '' ? null : $this->renderMarkdown($markdown, $locale);
            }
        }

        return null;
    }

    /** True once the table exists and holds at least one row (checked once per request). */
    private function tableReady(string $table): bool
    {
        if (! isset($this->ready[$table])) {
            try {
                $this->ready[$table] = Schema::hasTable($table)
                    && ($table === 'treasures' ? Treasure::query()->exists() : JournalArticle::query()->exists());
            } catch (Throwable) {
                $this->ready[$table] = false;
            }
        }

        return $this->ready[$table];
    }
}
