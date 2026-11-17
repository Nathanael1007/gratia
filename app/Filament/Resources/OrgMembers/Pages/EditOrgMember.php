<?php

namespace App\Filament\Resources\OrgMembers\Pages;

use App\Filament\Resources\OrgMembers\OrgMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrgMember extends EditRecord
{
    protected static string $resource = OrgMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
