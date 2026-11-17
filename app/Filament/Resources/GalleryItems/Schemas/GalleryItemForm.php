<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Foto / Video'),
                Select::make('type')
                    ->label('Tipe Media')
                    ->options(['photo' => 'Foto', 'video' => 'Video'])
                    ->required()
                    ->live(),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Konser' => 'Konser',
                        'Kompetisi' => 'Kompetisi',
                        'Latihan' => 'Latihan',
                        'Behind the Scenes' => 'Behind the Scenes',
                    ]),
                SpatieMediaLibraryFileUpload::make('photo')
                    ->label('Unggah Foto')
                    ->collection('photo')
                    ->image()
                    ->visible(fn ($get) => $get('type') === 'photo' || $get('type') === null),
                TextInput::make('youtube_url')
                    ->label('URL YouTube')
                    ->url()
                    ->visible(fn ($get) => $get('type') === 'video'),
                Toggle::make('is_featured')
                    ->label('Tandai Unggulan'),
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
