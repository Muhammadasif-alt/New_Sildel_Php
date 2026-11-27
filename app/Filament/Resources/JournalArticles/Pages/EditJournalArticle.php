<?php

namespace App\Filament\Resources\JournalArticles\Pages;

use App\Filament\Resources\JournalArticles\JournalArticleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJournalArticle extends EditRecord
{
    protected static string $resource = JournalArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
