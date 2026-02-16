<?php

namespace App\Filament\Resources\ChartOfAccountCategories\Pages;

use App\Filament\Resources\ChartOfAccountCategories\ChartOfAccountCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageChartOfAccountCategories extends ManageRecords
{
    protected static string $resource = ChartOfAccountCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
