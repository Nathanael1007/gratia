<?php

namespace App\Filament\Resources\Milestones\Schemas;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MilestoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->required(),
                TextInput::make('title')
                    ->label('Judul Pencapaian / Milestone')
                    ->required(),
                Textarea::make('description')
                    ->label('Keterangan / Cerita')
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('photo')
                    ->label('Foto Dokumentasi')
                    ->collection('photo')
                    ->image()
                    ->columnSpanFull(),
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
