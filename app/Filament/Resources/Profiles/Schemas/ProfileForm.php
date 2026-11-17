<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('section')
                    ->label('Bagian Konten')
                    ->options([
                        'history' => 'Sejarah',
                        'profile' => 'Profil Singkat',
                        'vision' => 'Visi',
                        'mission' => 'Misi',
                    ])
                    ->required(),
                TextInput::make('title')
                    ->label('Judul Bagian')
                    ->required(),
                Textarea::make('body')
                    ->label('Isi Konten')
                    ->rows(6)
                    ->required()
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
