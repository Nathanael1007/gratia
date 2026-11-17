<?php

namespace App\Filament\Resources\OrgMembers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class OrgMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('parent_id')
                    ->label('Atasan Langsung')
                    ->relationship('parent', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('Tidak ada (Tingkat tertinggi / Pembina)'),
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),
                TextInput::make('position')
                    ->label('Jabatan')
                    ->required(),
                SpatieMediaLibraryFileUpload::make('photo')
                    ->label('Foto Profil')
                    ->collection('photo')
                    ->image(),
                TextInput::make('order')
                    ->label('Urutan')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_published')
                    ->label('Status Terbit')
                    ->default(true),
            ]);
    }
}
