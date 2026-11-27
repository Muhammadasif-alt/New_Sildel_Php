<?php

namespace App\Filament\Resources\Treasures\Pages;

use App\Filament\Resources\Treasures\TreasureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTreasures extends ListRecords
{
    protected static string $resource = TreasureResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('New piece')];
    }
}
