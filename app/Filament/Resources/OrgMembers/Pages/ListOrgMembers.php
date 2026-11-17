<?php

namespace App\Filament\Resources\OrgMembers\Pages;

use App\Filament\Resources\OrgMembers\OrgMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrgMembers extends ListRecords
{
    protected static string $resource = OrgMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
