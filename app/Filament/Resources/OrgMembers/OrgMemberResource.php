<?php

namespace App\Filament\Resources\OrgMembers;

use App\Filament\Resources\OrgMembers\Pages\CreateOrgMember;
use App\Filament\Resources\OrgMembers\Pages\EditOrgMember;
use App\Filament\Resources\OrgMembers\Pages\ListOrgMembers;
use App\Filament\Resources\OrgMembers\Schemas\OrgMemberForm;
use App\Filament\Resources\OrgMembers\Tables\OrgMembersTable;
use App\Models\OrgMember;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrgMemberResource extends Resource
{
    protected static ?string $model = OrgMember::class;

    protected static ?string $navigationLabel = 'Struktur Organisasi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return OrgMemberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrgMembersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrgMembers::route('/'),
            'create' => CreateOrgMember::route('/create'),
            'edit' => EditOrgMember::route('/{record}/edit'),
        ];
    }
}
