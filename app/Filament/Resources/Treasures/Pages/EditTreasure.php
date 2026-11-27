<?php

namespace App\Filament\Resources\Treasures\Pages;

use App\Filament\Resources\Treasures\TreasureResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTreasure extends EditRecord
{
    protected static string $resource = TreasureResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
