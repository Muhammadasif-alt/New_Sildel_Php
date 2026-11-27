<?php

namespace App\Filament\Resources\JournalArticles\Pages;

use App\Filament\Resources\JournalArticles\JournalArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJournalArticle extends CreateRecord
{
    protected static string $resource = JournalArticleResource::class;
}
