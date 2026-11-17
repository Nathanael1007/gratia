<?php

namespace App\Filament\Resources\Achievements\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Nama Penghargaan / Prestasi')
                    ->required(),
                TextInput::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->required(),
                Select::make('level')
                    ->label('Tingkat')
                    ->options(['nasional' => 'Nasional', 'internasional' => 'Internasional'])
                    ->required(),
                TextInput::make('organizer')
                    ->label('Penyelenggara'),
                TextInput::make('rank')
                    ->label('Peringkat (Juara 1, Gold Medal, dll)'),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('photo')
                    ->label('Foto Dokumentasi / Piagam')
                    ->collection('photo')
                    ->image()
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Status Terbit')
                    ->default(true),
            ]);
    }
}
